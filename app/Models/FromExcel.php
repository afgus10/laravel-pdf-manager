<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FromExcel extends Model
{
    protected $fillable = [
        'filename',
        'headers',
        'rows',
    ];

    protected function casts(): array
    {
        return [
            'headers' => 'array',
            'rows' => 'array',
        ];
    }
}
