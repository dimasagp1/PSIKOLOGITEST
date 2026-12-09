<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'test_type',
        'assigned_by',
        'source',
        'status',
        'urutan',
        'due_at',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function result()
    {
        return $this->hasOne(PsychologicalTestResult::class);
    }

    public function kraeplinTest()
    {
        return $this->hasOne(KraeplinTest::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['assigned', 'in_progress']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function label(): string
    {
        return config('tests.' . $this->test_type . '.label', $this->test_type);
    }

    /**
     * Berikan tes default saat user baru mendaftar.
     * Hanya tes yang available dan auto_assign yang dibuat.
     */
    public static function assignDefaultsFor(User $user): void
    {
        $position = 1;
        foreach (config('tests') as $type => $test) {
            if (empty($test['available']) || empty($test['auto_assign'])) {
                continue;
            }

            static::firstOrCreate([
                'user_id' => $user->id,
                'test_type' => $type,
            ], [
                'assigned_by' => null,
                'source' => 'auto',
                'status' => 'assigned',
                'urutan' => $position++,
            ]);
        }
    }

    /**
     * Cari penugasan berurutan lebih awal yang belum selesai (mengunci tes ini).
     */
    public function blockingPreviousAssignment(): ?self
    {
        if ($this->urutan === null || !$this->user) {
            return null;
        }

        return $this->user->testAssignments()
            ->where('status', '!=', 'cancelled')
            ->where('id', '!=', $this->id)
            ->whereNotNull('urutan')
            ->where('urutan', '<', $this->urutan)
            ->where('status', '!=', 'completed')
            ->orderBy('urutan')
            ->first();
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
