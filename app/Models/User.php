<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Menunjuk langsung ke database bskp_attendance dan tabel users
     */
    protected $table = 'bskp_attendance.users';

    public function assessments()
    {
        return $this->hasMany(PerformanceAssessment::class);
    }

    public function scores()
    {
        return $this->hasMany(PerformanceScore::class, 'evaluator_id');
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nik',
        'name',
        'status',
        'dept',
        'dept_code',
        'jabatan',
        'pendidikan',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function evaluatorSetting()
    {
        return $this->hasOne(EmployeeEvaluator::class, 'user_nik', 'nik');
    }

    public function roles()
    {
        // parameter: model tujuan, nama tabel pivot, fk di tabel pivot u/ user, fk di tabel pivot u/ role, local key u/ user, local key u/ role
        return $this->belongsToMany(Role::class, 'user_roles', 'user_nik', 'role_id', 'nik', 'id');
    }

    public function hasRole($role): bool
    {
        if (! $this->relationLoaded('roles')) {
            $this->load('roles');
        }

        if (is_array($role)) {
            return $this->roles->whereIn('name', $role)->isNotEmpty();
        }

        return $this->roles->contains('name', $role);
    }
}
