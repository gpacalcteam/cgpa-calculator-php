<?php

declare(strict_types=1);

namespace GpaCalc;

/**
 * CGPA Calculator - A lightweight PHP library for calculating GPA, CGPA, and SGPA.
 * Supports 4.0 and 5.0 grading scales.
 *
 * @see https://gpacalc.app
 */
class GpaCalculator
{
    private const GRADE_POINTS_4 = [
        'A+' => 4.0, 'A' => 4.0, 'A-' => 3.7,
        'B+' => 3.3, 'B' => 3.0, 'B-' => 2.7,
        'C+' => 2.3, 'C' => 2.0, 'C-' => 1.7,
        'D+' => 1.3, 'D' => 1.0, 'D-' => 0.7,
        'F' => 0.0,
    ];

    private const GRADE_POINTS_5 = [
        'A' => 5.0, 'B' => 4.0, 'C' => 3.0,
        'D' => 2.0, 'E' => 1.0, 'F' => 0.0,
    ];

    /**
     * Calculate GPA for a list of courses.
     *
     * @param array $courses Array of ['grade' => string, 'credits' => float]
     * @param float $scale 4.0 or 5.0
     * @return float The calculated GPA
     */
    public static function calculateGpa(array $courses, float $scale = 4.0): float
    {
        if (empty($courses)) {
            throw new \InvalidArgumentException('Courses must not be empty');
        }

        $gradeMap = $scale === 5.0 ? self::GRADE_POINTS_5 : self::GRADE_POINTS_4;
        $totalPoints = 0.0;
        $totalCredits = 0.0;

        foreach ($courses as $course) {
            $grade = strtoupper(trim($course['grade']));
            $credits = (float) $course['credits'];

            if (!isset($gradeMap[$grade])) {
                throw new \InvalidArgumentException("Unknown grade: {$grade}");
            }
            if ($credits <= 0) {
                throw new \InvalidArgumentException('Credits must be positive');
            }

            $totalPoints += $gradeMap[$grade] * $credits;
            $totalCredits += $credits;
        }

        return round($totalPoints / $totalCredits, 2);
    }

    /**
     * Calculate cumulative GPA across multiple semesters.
     *
     * @param array $semesters Array of ['gpa' => float, 'credits' => float]
     * @return float The cumulative GPA
     */
    public static function calculateCgpa(array $semesters): float
    {
        if (empty($semesters)) {
            throw new \InvalidArgumentException('Semesters must not be empty');
        }

        $totalPoints = 0.0;
        $totalCredits = 0.0;

        foreach ($semesters as $sem) {
            $totalPoints += (float) $sem['gpa'] * (float) $sem['credits'];
            $totalCredits += (float) $sem['credits'];
        }

        return round($totalPoints / $totalCredits, 2);
    }

    /**
     * Convert a percentage score to GPA on a 4.0 scale.
     */
    public static function percentageToGpa(int $percentage): float
    {
        if ($percentage < 0 || $percentage > 100) {
            throw new \InvalidArgumentException('Percentage must be between 0 and 100');
        }

        if ($percentage >= 93) return 4.0;
        if ($percentage >= 90) return 3.7;
        if ($percentage >= 87) return 3.3;
        if ($percentage >= 83) return 3.0;
        if ($percentage >= 80) return 2.7;
        if ($percentage >= 77) return 2.3;
        if ($percentage >= 73) return 2.0;
        if ($percentage >= 70) return 1.7;
        if ($percentage >= 67) return 1.3;
        if ($percentage >= 63) return 1.0;
        if ($percentage >= 60) return 0.7;
        return 0.0;
    }

    /**
     * Convert a GPA value to a letter grade.
     */
    public static function gpaToLetter(float $gpa): string
    {
        if ($gpa >= 3.85) return 'A';
        if ($gpa >= 3.5) return 'A-';
        if ($gpa >= 3.15) return 'B+';
        if ($gpa >= 2.85) return 'B';
        if ($gpa >= 2.5) return 'B-';
        if ($gpa >= 2.15) return 'C+';
        if ($gpa >= 1.85) return 'C';
        if ($gpa >= 1.5) return 'C-';
        if ($gpa >= 1.15) return 'D+';
        if ($gpa >= 0.85) return 'D';
        if ($gpa >= 0.5) return 'D-';
        return 'F';
    }
}
