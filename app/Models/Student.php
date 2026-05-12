<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_id',
        'full_name',
        'course',
        'year_level',
        'email',
    ];

    /**
     * Returns a human-readable year level suffix.
     */
    public function getYearLevelLabelAttribute(): string
    {
        $suffixes = ['1st', '2nd', '3rd', '4th', '5th'];
        $index = $this->year_level - 1;
        return ($suffixes[$index] ?? $this->year_level) . ' Year';
    }
}
