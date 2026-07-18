<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Language extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'flag_emoji'];

    public function levels()
    {
        return $this->hasMany(Level::class)->orderBy('order_index');
    }

    public function modules()
    {
        return $this->hasManyThrough(Module::class, Level::class);
    }
}
