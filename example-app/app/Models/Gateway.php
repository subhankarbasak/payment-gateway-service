<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gateway extends Model
{
    protected $fillable = ['name', 'config', 'is_active'];
    protected $casts = ['config' => 'array'];
}
