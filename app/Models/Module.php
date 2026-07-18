<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'level_id',
        'title',
        'description',
        'prerequisite_module_id',
        'order_index',
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function prerequisite()
    {
        return $this->belongsTo(Module::class, 'prerequisite_module_id');
    }

    public function dependentModules()
    {
        return $this->hasMany(Module::class, 'prerequisite_module_id');
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    public function materialByType(string $type)
    {
        return $this->materials()->where('type', $type)->first();
    }

    public function userProgress()
    {
        return $this->hasMany(UserProgress::class);
    }

    /** Each module has one quiz */
    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    /**
     * UPGRADED GATEWAY: A module is accessible if:
     * - It has NO prerequisite (it's the first module), OR
     * - The prerequisite has been PASSED (status='passed', quiz_score >= 80) by the user.
     */
    public function isAccessibleByUser(User $user): bool
    {
        if (is_null($this->prerequisite_module_id)) {
            return true;
        }
        return $user->hasPassedModule($this->prerequisite_module_id);
    }
}
