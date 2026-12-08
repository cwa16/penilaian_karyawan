<?php
namespace App\Http\Controllers;

use App\Models\EmployeeEvaluator;
use App\Models\PerformanceAssessment;
use App\Models\PerformanceCriteria;
use App\Models\PerformancePeriod;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PerformanceController extends Controller
{
    public function form($periodId, $userId)
    {
        $user       = User::where('nik', $userId)->firstOrFail();
        $criteria   = PerformanceCriteria::with('scales')->orderBy('id')->get();
        $assignSlot = Auth::user();

        // 1️⃣ Tarik data mapping evaluator
        $evaluatorSetting = EmployeeEvaluator::where('user_nik', $userId)->first();

        if (! $evaluatorSetting) {
            return back()->with('error', 'Evaluator belum di-set untuk karyawan ini. Silakan hubungi HR/Admin.');
        }

        // 🔥 TAMBAHKAN KODE INI: Hitung batas maksimum evaluator yang ada nilainya
        $maxEvaluator = 1;
        if (! empty($evaluatorSetting->evaluator_2_nik)) {
            $maxEvaluator = 2;
        }
        if (! empty($evaluatorSetting->evaluator_3_nik)) {
            $maxEvaluator = 3;
        }

        // 2️⃣ Tentukan posisi Evaluator yang login
        $evaluatorOrder = null;
        if ($evaluatorSetting->evaluator_1_nik == $assignSlot->nik) {
            $evaluatorOrder = 1;
        } elseif ($evaluatorSetting->evaluator_2_nik == $assignSlot->nik) {
            $evaluatorOrder = 2;
        } elseif ($evaluatorSetting->evaluator_3_nik == $assignSlot->nik) {
            $evaluatorOrder = 3;
        }

        if (! $evaluatorOrder) {
            return back()->with('error', 'Akses ditolak. Anda tidak terdaftar sebagai evaluator untuk karyawan ini.');
        }

        $assessment = PerformanceAssessment::firstOrCreate([
            'user_nik'  => $userId,
            'period_id' => $periodId,
        ], [
            'status' => 'draft',
        ]);

        // 3️⃣ CEK PENGUNCIAN BERJENJANG
        $isLocked      = false;
        $lockMessage   = '';
        $previousOrder = $evaluatorOrder - 1;

        if ($previousOrder > 0) {
            $totalCriteria      = $criteria->count();
            $previousScoreCount = DB::table('performance_scores')
                ->where('assessment_id', $assessment->id)
                ->where('evaluator_order', $previousOrder)
                ->whereNotNull('score')
                ->count();

            // Kunci jika evaluator sebelumnya belum mengisi FULL seluruh kriteria
            if ($previousScoreCount < $totalCriteria) {
                $isLocked    = true;
                $lockMessage = "Penilaian dikunci. Evaluator {$previousOrder} belum menyelesaikan penilaian (baru {$previousScoreCount}/{$totalCriteria} kriteria).";
            }
        }

        $scores = DB::table('performance_scores')
            ->where('assessment_id', $assessment->id)
            ->get()
            ->groupBy('criteria_id')
            ->map(function ($items) {
                return $items->pluck('score', 'evaluator_order');
            });

        // Kirim variabel isLocked dan lockMessage ke view
        return view('admin.performance.form', compact(
            'user', 'criteria', 'assessment', 'scores', 'evaluatorOrder', 'isLocked', 'lockMessage', 'maxEvaluator'
        ));
    }

    public function save(Request $request)
    {
        $assessment = PerformanceAssessment::findOrFail($request->assessment_id);
        $cekSlot    = Auth::user();

        $evaluatorSetting = EmployeeEvaluator::where('user_nik', $assessment->user_nik)->first();

        $evaluatorOrder = null;
        if ($evaluatorSetting && $evaluatorSetting->evaluator_1_nik == $cekSlot->nik) {
            $evaluatorOrder = 1;
        } elseif ($evaluatorSetting && $evaluatorSetting->evaluator_2_nik == $cekSlot->nik) {
            $evaluatorOrder = 2;
        } elseif ($evaluatorSetting && $evaluatorSetting->evaluator_3_nik == $cekSlot->nik) {
            $evaluatorOrder = 3;
        }

        if (! $evaluatorOrder) {
            return back()->with('error', 'Akses ditolak.');
        }

        // 🔒 KEAMANAN EKSTRA: Tolak simpan jika berjenjang belum selesai
        $previousOrder = $evaluatorOrder - 1;
        if ($previousOrder > 0) {
            $totalCriteria      = PerformanceCriteria::count();
            $previousScoreCount = DB::table('performance_scores')
                ->where('assessment_id', $assessment->id)
                ->where('evaluator_order', $previousOrder)
                ->whereNotNull('score')
                ->count();

            if ($previousScoreCount < $totalCriteria) {
                return back()->with('error', "Gagal! Evaluator {$previousOrder} belum menyelesaikan penilaian.");
            }
        }

        // Proses penyimpanan normal
        foreach ($request->scores as $criteriaId => $evaluators) {
            foreach ($evaluators as $order => $score) {
                if ($order != $evaluatorOrder) {
                    continue;
                }

                if (empty($score)) {
                    continue;
                }

                DB::table('performance_scores')->updateOrInsert(
                    [
                        'assessment_id'   => $assessment->id,
                        'criteria_id'     => $criteriaId,
                        'evaluator_order' => $evaluatorOrder,
                    ],
                    [
                        'evaluator_nik' => $cekSlot->nik,
                        'score'         => $score,
                        'updated_at'    => now(),
                        'created_at'    => DB::raw('COALESCE(created_at, NOW())'),
                    ]
                );
            }
        }

        return back()->with('success', 'Penilaian Tahap ' . $evaluatorOrder . ' berhasil disimpan');
    }

    public function employeesByPeriod($periodId)
    {
        // Validasi period (WAJIB ADA)
        $period    = PerformancePeriod::findOrFail($periodId);
        $evaluator = Auth::user();

        if ($evaluator->status == 'Manager') {
            $deptCode = $evaluator->nik;

            switch ($deptCode) {
                case '200-138':
                    $employees = User::whereIn('dept', ['Security', 'FSD', 'FAD', 'Factory', 'Workshop'])
                        ->whereNotIn('status', ['Regular', 'Contract FL'])
                        ->orderBy('name')
                        ->get();
                    $evaluatorOrder = 2;
                    break;

                case 'Acc & Fin':
                    $employees = User::whereIn('dept', ['Acc & Fin',
                    ])
                        ->orderBy('name')
                        ->get();
                    $evaluatorOrder = 2;
                    break;

                case '193-007':
                    $employees = User::whereIn('dept', ['HR Legal', 'IT', 'HSE & DP'])
                        ->where('active', 'yes')
                        ->orderBy('name')
                        ->get();
                    $evaluatorOrder = 2;
                    break;

                case 'Div 1':
                    $employees = User::whereIn('dept', ['I/A', 'I/B', 'I/C'])
                        ->orderBy('name')
                        ->get();
                    $evaluatorOrder = 2;
                    break;

                case 'Div 2':
                    $employees = User::whereIn('dept', ['II/D', 'II/E', 'II/F'])
                        ->orderBy('name')
                        ->get();
                    $evaluatorOrder = 2;
                    break;

                case 'SPID':
                    $employees = User::whereIn('dept', ['SPID'])
                        ->orderBy('name')
                        ->get();
                    $evaluatorOrder = 2;
                    break;
            }

        } else {
            switch ($evaluator->dept) {
                case 'I/B':
                    $employees = User::whereIn('status', ['Monthly', 'Contract BSKP', 'Regular'])
                        ->whereIn('dept', ['I/A', 'I/B'])
                        ->orderBy('name')
                        ->where('active', 'yes')
                        ->where('status', 'Monthly')
                        ->get();
                    $evaluatorOrder = 1;
                    break;

                case 'II/D':
                    $employees = User::whereIn('status', ['Monthly', 'Contract BSKP', 'Regular'])
                        ->whereIn('dept', ['I/C', 'II/D'])
                        ->orderBy('name')
                        ->where('active', 'yes')
                        ->where('status', 'Monthly')
                        ->get();
                    $evaluatorOrder = 1;
                    break;

                case 'II/E':
                    $employees = User::whereIn('status', ['Monthly', 'Contract BSKP', 'Regular'])
                        ->whereIn('dept', ['II/E', 'II/F'])
                        ->orderBy('name')
                        ->where('active', 'yes')
                        ->where('status', 'Monthly')
                        ->get();
                    $evaluatorOrder = 1;
                    break;

                case 'Field':
                    $employees = User::whereIn('status', ['Monthly', 'Contract BSKP', 'Regular'])
                        ->whereIn('dept', ['I/A', 'I/B', 'I/C', 'II/D', 'II/E', 'II/F'])
                        ->orderBy('name')
                        ->where('active', 'yes')
                        ->whereIn('status', ['Monthly', 'Staff'])
                        ->get();
                    $evaluatorOrder = 1;
                    break;

                default:
                    $employees = User::whereIn('status', ['Monthly', 'Contract BSKP', 'Regular'])
                        ->where('dept', $evaluator->dept)
                        ->orderBy('name')
                        ->where('active', 'yes')
                        ->get();

                    $evaluatorOrder = 1;
            }

        }

        $q = request('q');

        if ($q) {
            $employees = $employees->filter(function ($emp) use ($q) {
                return str_contains(strtolower($emp->name), strtolower($q)) ||
                str_contains(strtolower($emp->nik), strtolower($q)) ||
                str_contains(strtolower($emp->jabatan), strtolower($q));
            });
        }

        $totalCriteria = PerformanceCriteria::count();

        $rows = $employees->map(function ($emp) use ($periodId, $evaluator, $totalCriteria) {

            $assessment = PerformanceAssessment::where([
                'user_nik'  => $emp->nik,
                'period_id' => $periodId,
            ])->first();

            $isLocked     = false;
            $lockMessage  = '';
            $currentOrder = null;

            // 1. Cek setting evaluator di database
            $evalSetup = EmployeeEvaluator::where('user_nik', $emp->nik)->first();

            if (! $evalSetup) {
                // Kondisi A: HR belum melakukan setting evaluator sama sekali
                $isLocked    = true;
                $lockMessage = "Evaluator Belum Diset";
            } else {
                // Kondisi B: Tentukan urutan user yang login (Eval 1, 2, atau 3)
                if ($evalSetup->evaluator_1_nik == $evaluator->nik) {
                    $currentOrder = 1;
                } elseif ($evalSetup->evaluator_2_nik == $evaluator->nik) {
                    $currentOrder = 2;
                } elseif ($evalSetup->evaluator_3_nik == $evaluator->nik) {
                    $currentOrder = 3;
                } else {
                    // Kondisi C: Setting ada, tapi user yang login BUKAN evaluatornya
                    $isLocked    = true;
                    $lockMessage = "Akses Ditolak";
                }
            }

            // 2. Kondisi D: Kunci jika Evaluator sebelumnya (berjenjang) belum melengkapi nilai
            if (! $isLocked && $currentOrder > 1) {
                $previousOrder      = $currentOrder - 1;
                $previousScoreCount = 0;

                if ($assessment) {
                    $previousScoreCount = DB::table('performance_scores')
                        ->where('assessment_id', $assessment->id)
                        ->where('evaluator_order', $previousOrder)
                        ->whereNotNull('score')
                        ->count();
                }

                if ($previousScoreCount < $totalCriteria) {
                    $isLocked    = true;
                    $lockMessage = "Tunggu Eval " . $previousOrder;
                }
            }

            return [
                'nik'        => $emp->nik,
                'name'       => $emp->name,
                'dept'       => $emp->dept,
                'status'     => $emp->status,
                'jabatan'    => $emp->jabatan,
                'pendidikan' => $emp->pendidikan,
                'assessment' => $assessment,
                'is_locked'  => $isLocked,
                'lock_msg'   => $lockMessage,
            ];
        });

        return view('admin.performance.periods.select-employee', compact('period', 'rows', 'evaluatorOrder')
        );
    }
}
