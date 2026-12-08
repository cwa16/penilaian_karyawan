<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeEvaluator extends Model
{
    protected $fillable = [
        'user_nik',
        'evaluator_1_nik',
        'evaluator_2_nik',
        'evaluator_3_nik',
    ];

    // Relasi untuk mengambil data User dari Evaluator 1
    public function eval1()
    {
        return $this->belongsTo(User::class, 'evaluator_1_nik', 'nik');
    }

    // Relasi untuk mengambil data User dari Evaluator 2
    public function eval2()
    {
        return $this->belongsTo(User::class, 'evaluator_2_nik', 'nik');
    }

    // Relasi untuk mengambil data User dari Evaluator 3
    public function eval3()
    {
        return $this->belongsTo(User::class, 'evaluator_3_nik', 'nik');
    }
}
