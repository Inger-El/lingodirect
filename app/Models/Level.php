<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Level extends Model
{
    use HasFactory;

    protected $fillable = ['language_id', 'name', 'order_index', 'description'];

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order_index');
    }
}
