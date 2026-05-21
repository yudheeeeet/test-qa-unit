<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UatChecklist extends Model
{
    protected $fillable = [
        'module',
        'scenario',
        'expected_result',
        'status',
        'notes',
    ];
}
