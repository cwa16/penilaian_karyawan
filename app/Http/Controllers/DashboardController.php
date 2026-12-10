<?php

namespace App\Http\Controllers;

use App\Models\EmployeeEvaluator;
use App\Models\KpiKualitatif;
use App\Models\PerformanceAssessment;
use App\Models\PerformanceCriteria;
use App\Models\PerformancePeriod;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $login = Auth::user();

        $status   = $request->get('status');
        $dept     = $request->get('dept');
        $jabatan  = $request->get('jabatan');
        $search   = $request->get('search');
        $periodId = $request->get('period_id');

        $periods = PerformancePeriod::orderByDesc('year')
            ->orderByDesc('id')
            ->get();

        $selectedPeriod = $periodId
            ? $periods->firstWhere('id', (int) $periodId)
            : ($periods->firstWhere('year', now()->year) ?? $periods->first());

        $baseScope = User::query()->where('active', 'yes');
        if ($login->status !== 'Manager') {
            $baseScope->where('dept', $login->dept);
        }

        $allStatus = (clone $baseScope)->whereNotNull('status')->where('status', '!=', '')
            ->distinct()->orderBy('status')->pluck('status');
        $allDept = (clone $baseScope)->whereNotNull('dept')->where('dept', '!=', '')
            ->distinct()->orderBy('dept')->pluck('dept');
        $allJabatan = (clone $baseScope)->whereNotNull('jabatan')->where('jabatan', '!=', '')
            ->distinct()->orderBy('jabatan')->pluck('jabatan');

        $query = clone $baseScope;
        if ($status) {
            $query->where('status', $status);
        }
        if ($dept) {
            $query->where('dept', $dept);
        }
        if ($jabatan) {
            $query->where('jabatan', $jabatan);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%');
            });
        }

        $allFilteredEmployees = $query->orderBy('name')->get();
        $employeeNiks         = $allFilteredEmployees->pluck('nik')->filter()->values();

        $criteriaList  = PerformanceCriteria::orderBy('id')->get();
        $totalCriteria = $criteriaList->count();

        $evaluatorConfiguredCount = $employeeNiks->isNotEmpty()
            ? EmployeeEvaluator::whereIn('user_nik', $employeeNiks)->count()
            : 0;

        $assessments     = collect();
        $assessmentByNik = collect();
        $scoreStats      = collect();
        $criteriaAvgRows = collect();

        if ($selectedPeriod && $employeeNiks->isNotEmpty()) {
            $assessments = PerformanceAssessment::where('period_id', $selectedPeriod->id)
                ->whereIn('user_nik', $employeeNiks)
                ->get(['id', 'user_nik', 'status']);

            $assessmentByNik = $assessments->keyBy('user_nik');
            $assessmentIds   = $assessments->pluck('id');

            if ($assessmentIds->isNotEmpty()) {
                $scoreStats = DB::table('performance_scores')
                    ->whereIn('assessment_id', $assessmentIds)
                    ->select(
                        'assessment_id',
                        'evaluator_order',
                        DB::raw('COUNT(*) as score_count'),
                        DB::raw('AVG(score) as avg_score')
                    )
                    ->groupBy('assessment_id', 'evaluator_order')
                    ->get()
                    ->groupBy('assessment_id');

                $criteriaAvgRows = DB::table('performance_scores')
                    ->whereIn('assessment_id', $assessmentIds)
                    ->select('criteria_id', DB::raw('AVG(score) as avg_score'), DB::raw('COUNT(*) as total_scores'))
                    ->groupBy('criteria_id')
                    ->get()
                    ->keyBy('criteria_id');
            }
        }

        $completedCount         = 0;
        $stage1Count            = 0;
        $notStartedCount        = 0;
        $eval1DoneCount         = 0;
        $eval2DoneCount         = 0;
        $employeeAssessmentMeta = [];

        foreach ($allFilteredEmployees as $emp) {
            $assessment = $assessmentByNik->get($emp->nik);
            $stats      = $assessment ? ($scoreStats->get($assessment->id) ?? collect()) : collect();

            $eval1Row   = $stats->firstWhere('evaluator_order', 1);
            $eval2Row   = $stats->firstWhere('evaluator_order', 2);
            $hasEval1   = $eval1Row && (int) $eval1Row->score_count > 0;
            $hasEval2   = $eval2Row && (int) $eval2Row->score_count > 0;

            if ($hasEval1) {
                $eval1DoneCount++;
            }
            if ($hasEval2) {
                $eval2DoneCount++;
            }

            if ($hasEval1 && $hasEval2) {
                $stage = 'Selesai';
                $completedCount++;
            } elseif ($hasEval1 || $hasEval2) {
                $stage = 'Tahap 1';
                $stage1Count++;
            } else {
                $stage = 'Belum Dinilai';
                $notStartedCount++;
            }

            $avgValues = collect([$eval1Row?->avg_score, $eval2Row?->avg_score])
                ->filter(fn ($v) => $v !== null);

            $employeeAssessmentMeta[$emp->nik] = [
                'stage'     => $stage,
                'has_eval1' => $hasEval1,
                'has_eval2' => $hasEval2,
                'avg_score' => $avgValues->isNotEmpty() ? round((float) $avgValues->avg(), 2) : null,
            ];
        }

        $totalEmployees   = $allFilteredEmployees->count();
        $assessedCount    = $completedCount + $stage1Count;
        $completionRate   = $totalEmployees > 0 ? round(($completedCount / $totalEmployees) * 100, 1) : 0;
        $progressRate     = $totalEmployees > 0 ? round(($assessedCount / $totalEmployees) * 100, 1) : 0;
        $evaluatorRate    = $totalEmployees > 0 ? round(($evaluatorConfiguredCount / $totalEmployees) * 100, 1) : 0;
        $totalDepartments = $allFilteredEmployees->pluck('dept')->filter()->unique()->count();

        $allScoresAvg = $assessments->isNotEmpty()
            ? DB::table('performance_scores')->whereIn('assessment_id', $assessments->pluck('id'))->avg('score')
            : null;
        $averageScore = $allScoresAvg !== null ? round((float) $allScoresAvg, 2) : 0;

        // Chart 1: Progress per Department
        $deptGroups = $allFilteredEmployees
            ->groupBy(fn ($emp) => $emp->dept ?: 'Lainnya')
            ->map(function ($group, $deptName) use ($employeeAssessmentMeta) {
                $done    = 0;
                $stage1  = 0;
                $pending = 0;

                foreach ($group as $emp) {
                    $stage = $employeeAssessmentMeta[$emp->nik]['stage'] ?? 'Belum Dinilai';
                    if ($stage === 'Selesai') {
                        $done++;
                    } elseif ($stage === 'Tahap 1') {
                        $stage1++;
                    } else {
                        $pending++;
                    }
                }

                return [
                    'dept'    => $deptName,
                    'total'   => $group->count(),
                    'done'    => $done,
                    'stage1'  => $stage1,
                    'pending' => $pending,
                ];
            })
            ->sortByDesc('total')
            ->values();

        $deptChartData = [
            'labels'  => $deptGroups->pluck('dept')->values(),
            'done'    => $deptGroups->pluck('done')->values(),
            'stage1'  => $deptGroups->pluck('stage1')->values(),
            'pending' => $deptGroups->pluck('pending')->values(),
        ];

        // Chart 2: Completion Donut
        $completionChartData = [
            'labels' => ['Selesai (Tahap 1 & 2)', 'Proses (Tahap 1)', 'Belum Dinilai'],
            'data'   => [$completedCount, $stage1Count, $notStartedCount],
        ];

        // Chart 3: Average Score per Criteria
        $criteriaChartData = [
            'labels' => $criteriaList->map(fn ($c) => $c->code . ' - ' . $c->name)->values(),
            'codes'  => $criteriaList->pluck('code')->values(),
            'data'   => $criteriaList->map(function ($c) use ($criteriaAvgRows) {
                $row = $criteriaAvgRows->get($c->id);
                return $row ? round((float) $row->avg_score, 2) : 0;
            })->values(),
        ];

        // Chart 4: KPI Kualitatif Grade Distribution (or Employee Status fallback)
        $kpiGrades = collect();
        if ($selectedPeriod && $employeeNiks->isNotEmpty()) {
            $kpiGrades = KpiKualitatif::where('period_id', $selectedPeriod->id)
                ->whereIn('nik', $employeeNiks)
                ->whereNotNull('grade')
                ->where('grade', '!=', '')
                ->select('grade', DB::raw('COUNT(*) as total'))
                ->groupBy('grade')
                ->orderBy('grade')
                ->get();
        }

        if ($kpiGrades->isNotEmpty()) {
            $secondaryChartData = [
                'mode'     => 'grade',
                'title'    => 'Distribusi Grade KPI Kualitatif',
                'subtitle' => 'Sebaran grade akhir karyawan pada periode ' . ($selectedPeriod->year ?? ''),
                'labels'   => $kpiGrades->pluck('grade')->values(),
                'data'     => $kpiGrades->pluck('total')->map(fn ($v) => (int) $v)->values(),
            ];
        } else {
            $statusBreakdown = $allFilteredEmployees
                ->groupBy(fn ($emp) => $emp->status ?: 'Tidak Diketahui')
                ->map(fn ($g) => $g->count())
                ->sortDesc();

            $secondaryChartData = [
                'mode'     => 'status',
                'title'    => 'Komposisi Status Kepegawaian',
                'subtitle' => 'Distribusi karyawan aktif berdasarkan status kerja',
                'labels'   => $statusBreakdown->keys()->values(),
                'data'     => $statusBreakdown->values(),
            ];
        }

        // Paginate filtered employees for the directory table while keeping charts scoped to all filtered data
        $perPage     = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $employees   = new LengthAwarePaginator(
            $allFilteredEmployees->forPage($currentPage, $perPage)->values(),
            $totalEmployees,
            $perPage,
            $currentPage,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('dashboard', compact(
            'employees',
            'employeeAssessmentMeta',
            'periods',
            'selectedPeriod',
            'status',
            'dept',
            'jabatan',
            'search',
            'allStatus',
            'allDept',
            'allJabatan',
            'totalEmployees',
            'totalDepartments',
            'totalCriteria',
            'evaluatorConfiguredCount',
            'evaluatorRate',
            'completedCount',
            'stage1Count',
            'notStartedCount',
            'assessedCount',
            'eval1DoneCount',
            'eval2DoneCount',
            'completionRate',
            'progressRate',
            'averageScore',
            'deptChartData',
            'completionChartData',
            'criteriaChartData',
            'secondaryChartData'
        ));
    }
}
