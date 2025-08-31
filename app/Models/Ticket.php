<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    public $incrementing = false; // because ULID is not auto-increment
    protected $keyType = 'string';

    protected $fillable = [
        'subject',
        'body',
        'status',
        'category',
        'note',
        'confidence',
        'explanation',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::ulid();
            }
        });
    }
}
