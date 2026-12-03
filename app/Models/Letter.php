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
        'reference_number',
        'reference_date',
        'category',
        'confidentiality',
        'urgency',
        'template',
        'body',
        'attachment_path',
        'main_unit',
        'main_recipient',
        'copy_unit',
        'copy_recipient',
        'verifier',
        'signatory',
        'delivery_method',
        'schedule_date',
        'schedule_time',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'document_date' => 'date',
            'reference_date' => 'date',
            'schedule_date' => 'date',
        ];
    }
}
