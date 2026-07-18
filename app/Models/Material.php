<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Material extends Model
{
    use HasFactory;

    protected $fillable = ['module_id', 'type', 'content_data'];

    protected $casts = [
        'content_data' => 'array',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
