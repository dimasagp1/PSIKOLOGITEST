<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PsychologicalTestResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_assignment_id',
        'user_id',
        'test_type',
        'status',
        'validation_status',
        'answers',
        'final_score',
        'interpretation',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'answers' => 'array',
        'final_score' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignment()
    {
        return $this->belongsTo(TestAssignment::class, 'test_assignment_id');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
