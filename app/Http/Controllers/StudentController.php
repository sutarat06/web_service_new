<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Group;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * แสดงรายการนักเรียนทั้งหมด
     */
    public function index()
    {
        $students = Student::with('group')
            ->orderBy('id', 'desc')
            ->paginate(20);
        
        return view('students.index', compact('students'));
    }

    /**
     * แสดงฟอร์มสร้างนักเรียนใหม่
     */
    public function create()
    {
        $groups = Group::all();
        return view('students.create', compact('groups'));
    }

    /**
     * บันทึกนักเรียนใหม่
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'group_id' => 'required|exists:groups,id',
            'student_code' => 'required|string|unique:students,student_code',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string'
        ]);

        $student = Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'เพิ่มข้อมูลนักเรียนสำเร็จ');
    }

    /**
     * แสดงรายละเอียดนักเรียน
     */
    public function show(Student $student)
    {
        $student->load('group', 'enrollments.subject', 'enrollments.grades');
        
        return view('students.show', compact('student'));
    }

    /**
     * แสดงฟอร์มแก้ไขนักเรียน
     */
    public function edit(Student $student)
    {
        $groups = Group::all();
        return view('students.edit', compact('student', 'groups'));
    }

    /**
     * อัปเดตข้อมูลนักเรียน
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20',
            'group_id' => 'required|exists:groups,id',
            'student_code' => 'required|string|unique:students,student_code,' . $student->id,
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string'
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'อัปเดตข้อมูลนักเรียนสำเร็จ');
    }

    /**
     * ลบนักเรียน
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'ลบข้อมูลนักเรียนสำเร็จ');
    }

    /**
     * แสดงตารางเรียนของนักเรียน
     */
    public function schedule(Student $student)
    {
        $enrollments = $student->enrollments()
            ->with(['subject.schedules' => function($query) {
                $query->with('teacher', 'group');
            }])
            ->get();

        return view('students.schedule', compact('student', 'enrollments'));
    }

    /**
     * แสดงผลการเรียนของนักเรียน
     */
    public function grades(Student $student)
    {
        $enrollments = $student->enrollments()
            ->with(['subject', 'teacher', 'grades'])
            ->get();

        return view('students.grades', compact('student', 'enrollments'));
    }

    /**
     * แสดงประวัติการเข้าเรียน
     */
    public function attendance(Student $student)
    {
        $attendances = $student->attendances()
            ->with(['schedule.subject', 'schedule.teacher'])
            ->orderBy('attendance_date', 'desc')
            ->paginate(50);

        // คำนวณสถิติ
        $totalAttendances = $student->attendances()->count();
        $presentCount = $student->attendances()->where('status', 'present')->count();
        $lateCount = $student->attendances()->where('status', 'late')->count();
        $absentCount = $student->attendances()->where('status', 'absent')->count();

        $stats = [
            'total' => $totalAttendances,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'present_percentage' => $totalAttendances > 0 ? round(($presentCount / $totalAttendances) * 100, 2) : 0
        ];

        return view('students.attendance', compact('student', 'attendances', 'stats'));
    }
}