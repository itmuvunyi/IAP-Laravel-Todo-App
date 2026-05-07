<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'text',
        'completed',
        'user_id',
    ];

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'completed' => 'boolean',
        ];
    }

    /**
     * Relationship: Todo belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}