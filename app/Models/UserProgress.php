<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'module_id',
        'status',       // studying | passed | failed
        'quiz_score',   // 0-100 integer
        'attempts',     // number of quiz attempts
        'completed_at',
    ];

    protected $casts = [
        'quiz_score'   => 'integer',
        'attempts'     => 'integer',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    /** Convenience helpers */
    public function isPassed(): bool { return $this->status === 'passed'; }
    public function isFailed(): bool { return $this->status === 'failed'; }
    public function isStudying(): bool { return $this->status === 'studying'; }

    /** Badge label for the UI */
    public function statusLabel(): string
    {
        return match($this->status) {
            'passed'   => '✅ Lulus',
            'failed'   => '❌ Gagal',
            'studying' => '📖 Sedang Belajar',
            default    => '—',
        };
    }
}
