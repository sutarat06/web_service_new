<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * แสดงรายการลงทะเบียนทั้งหมด
     */
    public function index(Request $request)
    {
        $query = Enrollment::with(['student', 'subject', 'teacher']);

        // กรองตามภาคเรียน
        if ($request->has('semester')) {
            $query->where('semester', $request->semester);
        }

        // กรองตามปีการศึกษา
        if ($request->has('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        // กรองตามสถานะ
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $enrollments = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('enrollments.index', compact('enrollments'));
    }

    /**
     * แสดงฟอร์มลงทะเบียนใหม่
     */
    public function create()
    {
        $students = Student::orderBy('first_name')->get();
        $subjects = Subject::with('teachers')->get();
        $teachers = Teacher::orderBy('first_name')->get();

        return view('enrollments.create', compact('students', 'subjects', 'teachers'));
    }

    /**
     * บันทึกการลงทะเบียนใหม่
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'semester' => 'required|string',
            'academic_year' => 'required|string',
            'enrollment_date' => 'required|date'
        ]);

        // เช็คว่านักเรียนลงทะเบียนวิชานี้แล้วหรือยัง
        $existingEnrollment = Enrollment::where('student_id', $validated['student_id'])
            ->where('subject_id', $validated['subject_id'])
            ->where('semester', $validated['semester'])
            ->where('academic_year', $validated['academic_year'])
            ->where('status', '!=', 'dropped')
            ->first();

        if ($existingEnrollment) {
            return back()->with('error', 'นักเรียนลงทะเบียนวิชานี้แล้ว');
        }

        $validated['status'] = 'enrolled';
        $enrollment = Enrollment::create($validated);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'ลงทะเบียนเรียนสำเร็จ');
    }

    /**
     * แสดงรายละเอียดการลงทะเบียน
     */
    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['student', 'subject', 'teacher', 'grades']);

        return view('enrollments.show', compact('enrollment'));
    }

    /**
     * ลบการลงทะเบียน
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'ยกเลิกการลงทะเบียนสำเร็จ');
    }

    /**
     * ถอนรายวิชา
     */
    public function drop(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'dropped']);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'ถอนรายวิชาสำเร็จ');
    }

    /**
     * แสดงรายชื่อนักเรียนในวิชา
     */
    public function bySubject(Subject $subject, Request $request)
    {
        $semester = $request->input('semester', '1/2567');
        $academicYear = $request->input('academic_year', '2567');

        $enrollments = Enrollment::where('subject_id', $subject->id)
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->with(['student', 'teacher'])
            ->get();

        return view('enrollments.by-subject', compact('subject', 'enrollments', 'semester', 'academicYear'));
    }
}