<?php


namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * แสดงรายการคะแนนทั้งหมด
     */
    public function index(Request $request)
    {
        $query = Grade::with(['enrollment.student', 'enrollment.subject', 'enrollment.teacher']);

        // กรองตามประเภทคะแนน
        if ($request->has('grade_type')) {
            $query->where('grade_type', $request->grade_type);
        }

        $grades = $query->orderBy('graded_date', 'desc')->paginate(50);

        return view('grades.index', compact('grades'));
    }

    /**
     * แสดงฟอร์มให้คะแนน
     */
    public function create(Request $request)
    {
        $enrollments = Enrollment::with(['student', 'subject', 'teacher'])
            ->where('status', 'enrolled')
            ->get();

        $gradeTypes = [
            'midterm' => 'สอบกลางภาค',
            'final' => 'สอบปลายภาค',
            'assignment' => 'งานที่มอบหมาย',
            'quiz' => 'แบบทดสอบย่อย',
            'project' => 'โปรเจค',
            'presentation' => 'การนำเสนอ'
        ];

        return view('grades.create', compact('enrollments', 'gradeTypes'));
    }

    /**
     * บันทึกคะแนน
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id',
            'grade_type' => 'required|string',
            'score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|min:0',
            'comment' => 'nullable|string',
            'graded_date' => 'required|date'
        ]);

        // คำนวณเกรดตัวอักษร
        $percentage = ($validated['score'] / $validated['max_score']) * 100;
        $validated['letter_grade'] = $this->calculateLetterGrade($percentage);

        Grade::create($validated);

        return redirect()
            ->route('grades.index')
            ->with('success', 'บันทึกคะแนนสำเร็จ');
    }

    /**
     * แสดงฟอร์มแก้ไขคะแนน
     */
    public function edit(Grade $grade)
    {
        $gradeTypes = [
            'midterm' => 'สอบกลางภาค',
            'final' => 'สอบปลายภาค',
            'assignment' => 'งานที่มอบหมาย',
            'quiz' => 'แบบทดสอบย่อย',
            'project' => 'โปรเจค',
            'presentation' => 'การนำเสนอ'
        ];

        return view('grades.edit', compact('grade', 'gradeTypes'));
    }

    /**
     * อัปเดตคะแนน
     */
    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'grade_type' => 'required|string',
            'score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|min:0',
            'comment' => 'nullable|string',
            'graded_date' => 'required|date'
        ]);

        // คำนวณเกรดตัวอักษร
        $percentage = ($validated['score'] / $validated['max_score']) * 100;
        $validated['letter_grade'] = $this->calculateLetterGrade($percentage);

        $grade->update($validated);

        return redirect()
            ->route('grades.index')
            ->with('success', 'อัปเดตคะแนนสำเร็จ');
    }

    /**
     * ลบคะแนน
     */
    public function destroy(Grade $grade)
    {
        $grade->delete();

        return redirect()
            ->route('grades.index')
            ->with('success', 'ลบคะแนนสำเร็จ');
    }

    /**
     * แสดงคะแนนตามการลงทะเบียน
     */
    public function byEnrollment(Enrollment $enrollment)
    {
        $grades = $enrollment->grades()
            ->orderBy('graded_date', 'desc')
            ->get();

        // คำนวณเกรดรวม
        $totalScore = $grades->sum('score');
        $maxScore = $grades->sum('max_score');
        $finalGrade = null;

        if ($maxScore > 0) {
            $percentage = ($totalScore / $maxScore) * 100;
            $finalGrade = [
                'percentage' => round($percentage, 2),
                'letter' => $this->calculateLetterGrade($percentage)
            ];
        }

        return view('grades.by-enrollment', compact('enrollment', 'grades', 'finalGrade'));
    }

    /**
     * รายงานผลการเรียนของนักเรียน
     */
    public function studentReport(Student $student, Request $request)
    {
        $semester = $request->input('semester', '1/2567');
        $academicYear = $request->input('academic_year', '2567');

        $enrollments = $student->enrollments()
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->with(['subject', 'teacher', 'grades'])
            ->get();

        // คำนวณเกรดแต่ละวิชา
        $results = $enrollments->map(function($enrollment) {
            $grades = $enrollment->grades;
            $totalScore = $grades->sum('score');
            $maxScore = $grades->sum('max_score');

            if ($maxScore > 0) {
                $percentage = ($totalScore / $maxScore) * 100;
                $letterGrade = $this->calculateLetterGrade($percentage);
            } else {
                $percentage = 0;
                $letterGrade = '-';
            }

            return [
                'enrollment' => $enrollment,
                'total_score' => $totalScore,
                'max_score' => $maxScore,
                'percentage' => round($percentage, 2),
                'letter_grade' => $letterGrade
            ];
        });

        // คำนวณ GPA
        $gpa = $this->calculateGPA($results);

        return view('grades.student-report', compact('student', 'results', 'gpa', 'semester', 'academicYear'));
    }

    /**
     * รายงานผลการเรียนของวิชา
     */
    public function subjectReport(Subject $subject, Request $request)
    {
        $semester = $request->input('semester', '1/2567');
        $academicYear = $request->input('academic_year', '2567');

        $enrollments = Enrollment::where('subject_id', $subject->id)
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->with(['student', 'grades'])
            ->get();

        // คำนวณเกรดแต่ละคน
        $results = $enrollments->map(function($enrollment) {
            $grades = $enrollment->grades;
            $totalScore = $grades->sum('score');
            $maxScore = $grades->sum('max_score');

            if ($maxScore > 0) {
                $percentage = ($totalScore / $maxScore) * 100;
                $letterGrade = $this->calculateLetterGrade($percentage);
            } else {
                $percentage = 0;
                $letterGrade = '-';
            }

            return [
                'student' => $enrollment->student,
                'total_score' => $totalScore,
                'max_score' => $maxScore,
                'percentage' => round($percentage, 2),
                'letter_grade' => $letterGrade
            ];
        });

        // สถิติ
        $stats = [
            'total_students' => $results->count(),
            'passed' => $results->where('letter_grade', '!=', 'F')->count(),
            'failed' => $results->where('letter_grade', 'F')->count(),
            'average' => $results->avg('percentage')
        ];

        return view('grades.subject-report', compact('subject', 'results', 'stats', 'semester', 'academicYear'));
    }

    /**
     * Export คะแนน
     */
    public function export(Subject $subject, Request $request)
    {
        $semester = $request->input('semester', '1/2567');
        $academicYear = $request->input('academic_year', '2567');

        // ดึงข้อมูล
        $enrollments = Enrollment::where('subject_id', $subject->id)
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->with(['student', 'grades'])
            ->get();

        // สร้างข้อมูล CSV
        $filename = "grades_{$subject->name}_{$semester}_{$academicYear}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($enrollments) {
            $file = fopen('php://output', 'w');
            
            // เพิ่ม BOM สำหรับ UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, ['รหัสนักเรียน', 'ชื่อ-นามสกุล', 'คะแนนรวม', 'คะแนนเต็ม', 'เปอร์เซ็นต์', 'เกรด']);
            
            // Data
            foreach ($enrollments as $enrollment) {
                $grades = $enrollment->grades;
                $totalScore = $grades->sum('score');
                $maxScore = $grades->sum('max_score');
                $percentage = $maxScore > 0 ? round(($totalScore / $maxScore) * 100, 2) : 0;
                $letterGrade = $maxScore > 0 ? $this->calculateLetterGrade($percentage) : '-';
                
                fputcsv($file, [
                    $enrollment->student->student_code ?? '-',
                    $enrollment->student->first_name . ' ' . $enrollment->student->last_name,
                    $totalScore,
                    $maxScore,
                    $percentage,
                    $letterGrade
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * คำนวณเกรดตัวอักษร
     */
    private function calculateLetterGrade($percentage)
    {
        if ($percentage >= 80) return 'A';
        if ($percentage >= 75) return 'B+';
        if ($percentage >= 70) return 'B';
        if ($percentage >= 65) return 'C+';
        if ($percentage >= 60) return 'C';
        if ($percentage >= 55) return 'D+';
        if ($percentage >= 50) return 'D';
        return 'F';
    }

    /**
     * คำนวณ GPA
     */
    private function calculateGPA($results)
    {
        if ($results->isEmpty()) return 0;

        $gradePoints = [
            'A' => 4.0,
            'B+' => 3.5,
            'B' => 3.0,
            'C+' => 2.5,
            'C' => 2.0,
            'D+' => 1.5,
            'D' => 1.0,
            'F' => 0.0
        ];

        $totalPoints = 0;
        $totalSubjects = 0;

        foreach ($results as $result) {
            $letterGrade = $result['letter_grade'];
            if (isset($gradePoints[$letterGrade])) {
                $totalPoints += $gradePoints[$letterGrade];
                $totalSubjects++;
            }
        }

        return $totalSubjects > 0 ? round($totalPoints / $totalSubjects, 2) : 0;
    }
}