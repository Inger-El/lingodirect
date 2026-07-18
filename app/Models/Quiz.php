<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = ['module_id', 'passing_score', 'title'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order_index');
    }

    /** Check whether a given score is a passing score */
    public function isPassed(int $score): bool
    {
        return $score >= $this->passing_score;
    }

    /** Total possible points in this quiz */
    public function totalPoints(): int
    {
        return $this->questions()->sum('points') ?: 100;
    }
}
