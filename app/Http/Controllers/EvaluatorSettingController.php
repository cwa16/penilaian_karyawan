<?php
namespace App\Http\Controllers;

use App\Models\EmployeeEvaluator;
use App\Models\User;
use Illuminate\Http\Request;

class EvaluatorSettingController extends Controller
{
    public function index(Request $request)
    {
        // Ambil list semua karyawan yang bisa jadi evaluator untuk mengisi dropdown
        $evaluators = User::orderBy('name')->get();

        // Query karyawan yang akan disetting (Bisa di-filter per departemen jika datanya banyak)
        // Eager load setting beserta relasi nama evaluator 1, 2, dan 3
        $query = User::with(['evaluatorSetting.eval1', 'evaluatorSetting.eval2', 'evaluatorSetting.eval3'])
                    ->whereIn('status', ['Manager', 'Staff', 'Monthly'])
                    ->where('active', 'yes') // Hanya ambil karyawan aktif
                    ->orderBy('name');

        if ($request->filled('dept')) {
            $query->where('dept', $request->dept);
        } else {
            // Default filter (opsional, sesuaikan dengan nama departemen kebun)
            // $query->where('dept', 'Div 1');
        }

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%')
                ->orWhere('nik', 'like', '%' . $request->q . '%');
        }

        $employees = $query->paginate(50)->withQueryString();

        // List departemen unik untuk filter dropdown
        $departments = User::select('dept')->distinct()->whereNotNull('dept')->pluck('dept');

        return view('admin.evaluator_settings.index', compact('employees', 'evaluators', 'departments'));
    }

    public function store(Request $request)
    {
        // Data dikirim dalam bentuk array: mappings[NIK][evaluator_1_nik] = ...
        if ($request->has('mappings')) {
            foreach ($request->mappings as $userNik => $evals) {
                // Hanya simpan jika minimal ada 1 evaluator yang diset, atau update yang sudah ada
                EmployeeEvaluator::updateOrCreate(
                    ['user_nik' => $userNik],
                    [
                        'evaluator_1_nik' => $evals['eval_1'] ?? null,
                        'evaluator_2_nik' => $evals['eval_2'] ?? null,
                        'evaluator_3_nik' => $evals['eval_3'] ?? null,
                    ]
                );
            }
        }

        return back()->with('success', 'Setting evaluator berhasil disimpan.');
    }
}
