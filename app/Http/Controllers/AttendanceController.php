<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * แสดงรายการเช็คชื่อทั้งหมด
     */
    public function index(Request $request)
    {
        $query = Attendance::with(['student', 'schedule.subject', 'schedule.teacher']);

        // กรองตามวันที่
        if ($request->has('date')) {
            $query->whereDate('attendance_date', $request->date);
        }

        // กรองตามสถานะ
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('attendance_date', 'desc')->paginate(50);

        return view('attendances.index', compact('attendances'));
    }

    /**
     * แสดงฟอร์มเช็คชื่อ
     */
    public function create()
    {
        $schedules = Schedule::with(['subject', 'teacher', 'group'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('attendances.create', compact('schedules'));
    }

    /**
     * บันทึกการเช็คชื่อ
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'schedule_id' => 'required|exists:schedules,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused',
            'note' => 'nullable|string',
            'check_in_time' => 'nullable|date_format:H:i'
        ]);

        // เช็คว่ามีการเช็คชื่อนี้แล้วหรือยัง
        $existingAttendance = Attendance::where('student_id', $validated['student_id'])
            ->where('schedule_id', $validated['schedule_id'])
            ->whereDate('attendance_date', $validated['attendance_date'])
            ->first();

        if ($existingAttendance) {
            $existingAttendance->update($validated);
            $message = 'อัปเดตการเช็คชื่อสำเร็จ';
        } else {
            Attendance::create($validated);
            $message = 'บันทึกการเช็คชื่อสำเร็จ';
        }

        return redirect()
            ->route('attendances.index')
            ->with('success', $message);
    }

    /**
     * แสดงฟอร์มแก้ไขการเช็คชื่อ
     */
    public function edit(Attendance $attendance)
    {
        $schedules = Schedule::with(['subject', 'teacher'])->get();
        return view('attendances.edit', compact('attendance', 'schedules'));
    }

    /**
     * อัปเดตการเช็คชื่อ
     */
    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'status' => 'required|in:present,absent,late,excused',
            'note' => 'nullable|string',
            'check_in_time' => 'nullable|date_format:H:i'
        ]);

        $attendance->update($validated);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'อัปเดตการเช็คชื่อสำเร็จ');
    }

    /**
     * แสดงรายการเช็คชื่อตามตารางเรียน
     */
    public function bySchedule(Schedule $schedule)
    {
        $today = Carbon::today();
        
        // ดึงนักเรียนที่ลงทะเบียนในวิชานี้
        $students = Student::whereHas('enrollments', function($query) use ($schedule) {
            $query->where('subject_id', $schedule->subject_id)
                  ->where('status', 'enrolled');
        })->get();

        // ดึงข้อมูลการเช็คชื่อวันนี้
        $attendances = Attendance::where('schedule_id', $schedule->id)
            ->whereDate('attendance_date', $today)
            ->get()
            ->keyBy('student_id');

        return view('attendances.by-schedule', compact('schedule', 'students', 'attendances', 'today'));
    }

    /**
     * เช็คชื่อทั้งห้อง
     */
    public function checkAttendance(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'attendance_date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:present,absent,late,excused',
            'attendances.*.note' => 'nullable|string'
        ]);

        foreach ($validated['attendances'] as $attendanceData) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $attendanceData['student_id'],
                    'schedule_id' => $schedule->id,
                    'attendance_date' => $validated['attendance_date']
                ],
                [
                    'status' => $attendanceData['status'],
                    'note' => $attendanceData['note'] ?? null,
                    'check_in_time' => now()->format('H:i')
                ]
            );
        }

        return redirect()
            ->route('attendances.bySchedule', $schedule)
            ->with('success', 'บันทึกการเช็คชื่อทั้งห้องสำเร็จ');
    }

    /**
     * รายงานการเข้าเรียนของนักเรียน
     */
    public function studentReport(Student $student)
    {
        $attendances = $student->attendances()
            ->with(['schedule.subject', 'schedule.teacher'])
            ->orderBy('attendance_date', 'desc')
            ->get();

        // สถิติ
        $totalAttendances = $attendances->count();
        $stats = [
            'total' => $totalAttendances,
            'present' => $attendances->where('status', 'present')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'excused' => $attendances->where('status', 'excused')->count()
        ];

        if ($totalAttendances > 0) {
            $stats['present_percentage'] = round(($stats['present'] / $totalAttendances) * 100, 2);
            $stats['absent_percentage'] = round(($stats['absent'] / $totalAttendances) * 100, 2);
        }

        return view('attendances.student-report', compact('student', 'attendances', 'stats'));
    }

    /**
     * รายงานการเข้าเรียนของวิชา
     */
    public function subjectReport(Subject $subject, Request $request)
    {
        $semester = $request->input('semester', '1/2567');
        $academicYear = $request->input('academic_year', '2567');

        // ดึงตารางเรียนของวิชานี้
        $schedules = $subject->schedules()
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->get();

        // ดึงข้อมูลการเช็คชื่อ
        $attendances = Attendance::whereIn('schedule_id', $schedules->pluck('id'))
            ->with(['student', 'schedule'])
            ->get();

        // สรุปสถิติแต่ละนักเรียน
        $studentStats = $attendances->groupBy('student_id')->map(function($studentAttendances) {
            $total = $studentAttendances->count();
            return [
                'student' => $studentAttendances->first()->student,
                'total' => $total,
                'present' => $studentAttendances->where('status', 'present')->count(),
                'late' => $studentAttendances->where('status', 'late')->count(),
                'absent' => $studentAttendances->where('status', 'absent')->count(),
                'excused' => $studentAttendances->where('status', 'excused')->count(),
                'percentage' => $total > 0 ? round(($studentAttendances->where('status', 'present')->count() / $total) * 100, 2) : 0
            ];
        });

        return view('attendances.subject-report', compact('subject', 'studentStats', 'semester', 'academicYear'));
    }
}