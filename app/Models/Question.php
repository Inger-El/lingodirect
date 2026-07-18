<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'question_text',
        'type',
        'options',
        'correct_answer',
        'explanation',
        'points',
        'order_index',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Check if a user-submitted answer is correct.
     * For multiple_choice: exact string match (case-insensitive).
     * For fill_blank: trim + lowercase comparison.
     */
    public function isCorrect(string $userAnswer): bool
    {
        $correct = strtolower(trim($this->correct_answer));
        $given   = strtolower(trim($userAnswer));

        if ($this->type === 'fill_blank') {
            // Allow some flexibility: check if the answer contains the key phrase
            return str_contains($given, $correct) || $correct === $given;
        }

        return $given === $correct;
    }
}
