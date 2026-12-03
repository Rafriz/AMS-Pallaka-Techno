<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    protected $fillable = [
        'type',
        'number',
        'subject',
        'document_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'document_date' => 'date',
        ];
    }
}
