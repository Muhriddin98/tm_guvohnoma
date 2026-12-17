<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    public const GRADE_NAMES = [
        3 => 'Qoniqarli',
        4 => 'Yaxshi',
        5 => "A'lo",
    ];

    protected $fillable = [
        'certificate_number',
        'full_name',
        'training_hours',
        'categories',
        'start_date',
        'end_date',
        'exam_date',
        'meeting_number',
        'grade_yhhq',
        'grade_theory_practice',
        'grade_machine_control',
        'issue_date',
        'commission_head_name',
        'pdf_path',
    ];

    protected $casts = [
        'training_hours' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'exam_date' => 'date',
        'grade_yhhq' => 'integer',
        'grade_theory_practice' => 'integer',
        'grade_machine_control' => 'integer',
        'issue_date' => 'date',
    ];

    public static function gradeName(?int $grade): string
    {
        return self::GRADE_NAMES[$grade] ?? '';
    }
}
