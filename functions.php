<?php
/**
 * Result Computation Module (Section 4.4, 4.13).
 * Converts a numeric score to a letter grade and grade point, and
 * computes GPA / CGPA following the algorithm in Section 4.13.
 */

/**
 * Convert a 0-100 score to [grade, grade_point].
 * Standard ND grading scale used across Nigerian polytechnics.
 */
function score_to_grade(float $score): array
{
    if ($score >= 70) return ['A', 4.00];
    if ($score >= 60) return ['B', 3.00];
    if ($score >= 50) return ['C', 2.00];
    if ($score >= 45) return ['D', 1.00];
    if ($score >= 40) return ['E', 0.50];
    return ['F', 0.00];
}

/**
 * Recompute grade + grade_point for a single result row and save it.
 * Called whenever a lecturer enters or updates a score (Section 4.15).
 */
function save_result(PDO $pdo, int $regId, float $score): void
{
    [$grade, $gradePoint] = score_to_grade($score);

    $stmt = $pdo->prepare("
        INSERT INTO results (reg_id, score, grade, grade_point)
        VALUES (:reg_id, :score, :grade, :grade_point)
        ON DUPLICATE KEY UPDATE
            score = :score2, grade = :grade2, grade_point = :grade_point2
    ");
    $stmt->execute([
        ':reg_id'        => $regId,
        ':score'         => $score,
        ':grade'         => $grade,
        ':grade_point'   => $gradePoint,
        ':score2'        => $score,
        ':grade2'        => $grade,
        ':grade_point2'  => $gradePoint,
    ]);
}

/**
 * Compute GPA for one student in one semester.
 * Implements the weighted-average algorithm from Section 4.13:
 *   GPA = sum(grade_point * credit_unit) / sum(credit_unit)
 */
function compute_semester_gpa(PDO $pdo, string $studentId, string $semester): ?float
{
    $stmt = $pdo->prepare("
        SELECT r.grade_point, c.credit_unit
        FROM registrations reg
        JOIN courses c   ON c.course_code = reg.course_code
        JOIN results r   ON r.reg_id = reg.reg_id
        WHERE reg.student_id = :sid AND reg.semester = :sem
    ");
    $stmt->execute([':sid' => $studentId, ':sem' => $semester]);
    $rows = $stmt->fetchAll();

    if (!$rows) return null;

    $totalWeighted = 0.0;
    $totalUnits    = 0;
    foreach ($rows as $row) {
        $totalWeighted += $row['grade_point'] * $row['credit_unit'];
        $totalUnits    += $row['credit_unit'];
    }

    return $totalUnits > 0 ? round($totalWeighted / $totalUnits, 2) : null;
}

/**
 * Compute CGPA across ALL semesters a student has completed.
 * Same weighted-average algorithm applied cumulatively (Section 4.13).
 */
function compute_cgpa(PDO $pdo, string $studentId): ?float
{
    $stmt = $pdo->prepare("
        SELECT r.grade_point, c.credit_unit
        FROM registrations reg
        JOIN courses c   ON c.course_code = reg.course_code
        JOIN results r   ON r.reg_id = reg.reg_id
        WHERE reg.student_id = :sid
    ");
    $stmt->execute([':sid' => $studentId]);
    $rows = $stmt->fetchAll();

    if (!$rows) return null;

    $totalWeighted = 0.0;
    $totalUnits    = 0;
    foreach ($rows as $row) {
        $totalWeighted += $row['grade_point'] * $row['credit_unit'];
        $totalUnits    += $row['credit_unit'];
    }

    return $totalUnits > 0 ? round($totalWeighted / $totalUnits, 2) : null;
}

/** Simple HTML-escape helper used throughout the views. */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
