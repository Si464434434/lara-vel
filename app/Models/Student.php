<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'class_id',
        'roll_no',
        'admission_no',
        'phone',
        'address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function getAttendancePercentageAttribute(): float
    {
        $total = $this->attendanceRecords()->count();
        if ($total === 0) {
            return 0.0;
        }

        $presentLike = $this->attendanceRecords()
            ->whereIn('status', ['present', 'late'])
            ->count();

        return round(($presentLike / $total) * 100, 2);
    }
}
