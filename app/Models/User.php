<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Role helpers ─────────────────────────────────────────────────────────
    public function isAdmin(): bool  { return $this->role === 'admin'; }
    public function isStudent(): bool { return $this->role === 'student'; }

    // ── Relationships ─────────────────────────────────────────────────────────
    public function progress()
    {
        return $this->hasMany(UserProgress::class);
    }

    /** Returns progress records where status = 'passed' */
    public function passedModules()
    {
        return $this->hasMany(UserProgress::class)->where('status', 'passed');
    }

    /**
     * Check whether the user has PASSED (status=passed, quiz_score >= 80)
     * a specific module. This is the KEY gateway check.
     */
    public function hasPassedModule(int $moduleId): bool
    {
        return $this->progress()
            ->where('module_id', $moduleId)
            ->where('status', 'passed')
            ->exists();
    }

    /** Get the progress record for a specific module */
    public function progressForModule(int $moduleId): ?UserProgress
    {
        return $this->progress()->where('module_id', $moduleId)->first();
    }
}
