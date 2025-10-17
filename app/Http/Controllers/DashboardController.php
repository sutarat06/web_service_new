<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Enrollment;
use App\Models\Attendance;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * แสดงหน้า Dashboard หลัก
     */
    public function index()
    {
        // สถิติทั่วไป
        $stats = [
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_subjects' => Subject::count(),
            'total_enrollments' => Enrollment::where('status', 'enrolled')->count()
        ];

        // ข่าวสารล่าสุด
        $announcements = Announcement::active()
            ->pinned()
            ->with('creator')
            ->take(5)
            ->get();

        // การเข้าเรียนวันนี้
        $today = Carbon::today();
        $attendanceToday = Attendance::whereDate('attendance_date', $today)
            ->get();

        $attendanceStats = [
            'total' => $attendanceToday->count(),
            'present' => $attendanceToday->where('status', 'present')->count(),
            'late' => $attendanceToday->where('status', 'late')->count(),
            'absent' => $attendanceToday->where('status', 'absent')->count()
        ];

        // วิชาที่มีการลงทะเบียนมากที่สุด
        $popularSubjects = Subject::withCount(['enrollments' => function($query) {
                $query->where('status', 'enrolled');
            }])
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'announcements', 'attendanceStats', 'popularSubjects'));
    }
}

// ========================================
// app/Http/Controllers/HomeController.php
// ========================================

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * แสดงหน้าหลัก
     */
    public function index()
    {
        // ข่าวสารล่าสุด 3 รายการ
        $announcements = Announcement::active()
            ->with('creator')
            ->orderBy('is_pinned', 'desc')
            ->orderBy('publish_date', 'desc')
            ->take(3)
            ->get();

        return view('welcome', compact('announcements'));
    }
}

// ========================================
// app/Http/Controllers/ScheduleController.php
// ========================================

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Group;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * แสดงรายการตารางเรียนทั้งหมด
     */
    public function index(Request $request)
    {
        $query = Schedule::with(['subject', 'teacher', 'group']);

        // กรองตามวัน
        if ($request->has('day_of_week')) {
            $query->where('day_of_week', $request->day_of_week);
        }

        // กรองตามภาคเรียน
        if ($request->has('semester')) {
            $query->where('semester', $request->semester);
        }

        $schedules = $query->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(50);

        return view('schedules.index', compact('schedules'));
    }

    /**
     * แสดงฟอร์มสร้างตารางเรียน
     */
    public function create()
    {
        $subjects = Subject::all();
        $teachers = Teacher::all();
        $groups = Group::all();

        $days = [
            'monday' => 'จันทร์',
            'tuesday' => 'อังคาร',
            'wednesday' => 'พุธ',
            'thursday' => 'พฤหัสบดี',
            'friday' => 'ศุกร์',
            'saturday' => 'เสาร์',
            'sunday' => 'อาทิตย์'
        ];

        return view('schedules.create', compact('subjects', 'teachers', 'groups', 'days'));
    }

    /**
     * บันทึกตารางเรียน
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'group_id' => 'required|exists:groups,id',
            'room' => 'required|string|max:50',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'semester' => 'required|string',
            'academic_year' => 'required|string'
        ]);

        // เช็คว่าห้องว่างหรือไม่
        $conflictRoom = Schedule::where('room', $validated['room'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where('semester', $validated['semester'])
            ->where('academic_year', $validated['academic_year'])
            ->where(function($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                      ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })
            ->exists();

        if ($conflictRoom) {
            return back()->with('error', 'ห้องเรียนไม่ว่างในช่วงเวลานี้');
        }

        // เช็คว่าอาจารย์ว่างหรือไม่
        $conflictTeacher = Schedule::where('teacher_id', $validated['teacher_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where('semester', $validated['semester'])
            ->where('academic_year', $validated['academic_year'])
            ->where(function($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                      ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })
            ->exists();

        if ($conflictTeacher) {
            return back()->with('error', 'อาจารย์มีตารางสอนในช่วงเวลานี้แล้ว');
        }

        Schedule::create($validated);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'สร้างตารางเรียนสำเร็จ');
    }

    /**
     * แสดงรายละเอียดตารางเรียน
     */
    public function show(Schedule $schedule)
    {
        $schedule->load(['subject', 'teacher', 'group']);
        return view('schedules.show', compact('schedule'));
    }

    /**
     * แสดงฟอร์มแก้ไขตารางเรียน
     */
    public function edit(Schedule $schedule)
    {
        $subjects = Subject::all();
        $teachers = Teacher::all();
        $groups = Group::all();

        $days = [
            'monday' => 'จันทร์',
            'tuesday' => 'อังคาร',
            'wednesday' => 'พุธ',
            'thursday' => 'พฤหัสบดี',
            'friday' => 'ศุกร์',
            'saturday' => 'เสาร์',
            'sunday' => 'อาทิตย์'
        ];

        return view('schedules.edit', compact('schedule', 'subjects', 'teachers', 'groups', 'days'));
    }

    /**
     * อัปเดตตารางเรียน
     */
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'group_id' => 'required|exists:groups,id',
            'room' => 'required|string|max:50',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'semester' => 'required|string',
            'academic_year' => 'required|string'
        ]);

        $schedule->update($validated);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'อัปเดตตารางเรียนสำเร็จ');
    }

    /**
     * ลบตารางเรียน
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('success', 'ลบตารางเรียนสำเร็จ');
    }

    /**
     * แสดงตารางตามวัน
     */
    public function byDay($day)
    {
        $schedules = Schedule::where('day_of_week', $day)
            ->with(['subject', 'teacher', 'group'])
            ->orderBy('start_time')
            ->get();

        $dayNames = [
            'monday' => 'จันทร์',
            'tuesday' => 'อังคาร',
            'wednesday' => 'พุธ',
            'thursday' => 'พฤหัสบดี',
            'friday' => 'ศุกร์',
            'saturday' => 'เสาร์',
            'sunday' => 'อาทิตย์'
        ];

        $dayName = $dayNames[$day] ?? $day;

        return view('schedules.by-day', compact('schedules', 'day', 'dayName'));
    }

    /**
     * แสดงตารางตามห้องเรียน
     */
    public function byRoom($room)
    {
        $schedules = Schedule::where('room', $room)
            ->with(['subject', 'teacher', 'group'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('schedules.by-room', compact('schedules', 'room'));
    }
}