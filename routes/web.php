<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AnnouncementController;

// ========================================
// หน้าหลักและหน้าทั่วไป (ตรงกับ HTML ที่มี)
// ========================================

// หน้าแรก - home.blade.php
Route::get('/', [HomeController::class, 'index'])->name('home');

// Dashboard - dashboard.blade.php
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// เกี่ยวกับเรา
Route::get('/about', [PageController::class, 'about'])->name('about');

// ติดต่อเรา
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');

// ========================================
// ระบบจัดการนักเรียน (Students)
// ========================================
Route::prefix('students')->name('students.')->group(function () {
    // หน้ารายการนักเรียน - students/index.blade.php
    Route::get('/', [StudentController::class, 'index'])->name('index');
    
    // หน้าเพิ่มนักเรียน - students/create.blade.php
    Route::get('/add', [StudentController::class, 'create'])->name('add');
    Route::post('/store', [StudentController::class, 'store'])->name('store');
    
    // หน้ารายละเอียดนักเรียน - students/show.blade.php
    Route::get('/{student}', [StudentController::class, 'show'])->name('show');
    
    // หน้าแก้ไขนักเรียน - students/edit.blade.php
    Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
    Route::put('/{student}', [StudentController::class, 'update'])->name('update');
    
    // ลบนักเรียน
    Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
    
    // หน้าตารางเรียนของนักเรียน - students/schedule.blade.php
    Route::get('/{student}/schedule', [StudentController::class, 'schedule'])->name('schedule');
    
    // หน้าผลการเรียน - students/grades.blade.php
    Route::get('/{student}/grades', [StudentController::class, 'grades'])->name('grades');
    
    // หน้าประวัติการเข้าเรียน - students/attendance.blade.php
    Route::get('/{student}/attendance', [StudentController::class, 'attendance'])->name('attendance');
});

// ========================================
// ระบบจัดการอาจารย์ (Teachers)
// ========================================
Route::prefix('teachers')->name('teachers.')->group(function () {
    // หน้ารายการอาจารย์ - teachers/index.blade.php
    Route::get('/', [TeacherController::class, 'index'])->name('index');
    
    // หน้าเพิ่มอาจารย์ - teachers/create.blade.php
    Route::get('/add', [TeacherController::class, 'create'])->name('add');
    Route::post('/store', [TeacherController::class, 'store'])->name('store');
    
    // หน้ารายละเอียดอาจารย์ - teachers/show.blade.php
    Route::get('/{teacher}', [TeacherController::class, 'show'])->name('show');
    
    // หน้าแก้ไขอาจารย์ - teachers/edit.blade.php
    Route::get('/{teacher}/edit', [TeacherController::class, 'edit'])->name('edit');
    Route::put('/{teacher}', [TeacherController::class, 'update'])->name('update');
    
    // ลบอาจารย์
    Route::delete('/{teacher}', [TeacherController::class, 'destroy'])->name('destroy');
    
    // หน้าตารางสอน - teachers/schedule.blade.php
    Route::get('/{teacher}/schedule', [TeacherController::class, 'schedule'])->name('schedule');
});

// ========================================
// ระบบจัดการวิชา (Subjects/Courses)
// ========================================
Route::prefix('subjects')->name('subjects.')->group(function () {
    // หน้ารายการวิชา - subjects/index.blade.php
    Route::get('/', [SubjectController::class, 'index'])->name('index');
    
    // หน้าเพิ่มวิชา - subjects/create.blade.php
    Route::get('/add', [SubjectController::class, 'create'])->name('add');
    Route::post('/store', [SubjectController::class, 'store'])->name('store');
    
    // หน้ารายละเอียดวิชา - subjects/show.blade.php
    Route::get('/{subject}', [SubjectController::class, 'show'])->name('show');
    
    // หน้าแก้ไขวิชา - subjects/edit.blade.php
    Route::get('/{subject}/edit', [SubjectController::class, 'edit'])->name('edit');
    Route::put('/{subject}', [SubjectController::class, 'update'])->name('update');
    
    // ลบวิชา
    Route::delete('/{subject}', [SubjectController::class, 'destroy'])->name('destroy');
    
    // หน้ารายชื่อนักเรียนในวิชา - subjects/students.blade.php
    Route::get('/{subject}/students', [SubjectController::class, 'students'])->name('students');
});

// Redirect courses -> subjects (เพื่อความเข้ากันได้กับ HTML เดิม)
Route::get('/courses', fn() => redirect()->route('subjects.index'));
Route::get('/courses/{id}', fn($id) => redirect()->route('subjects.show', $id));

// ========================================
// ระบบเช็คชื่อ (Attendance)
// ========================================
Route::prefix('attendance')->name('attendance.')->group(function () {
    // หน้ารายการเช็คชื่อ - attendance/index.blade.php
    Route::get('/', [AttendanceController::class, 'index'])->name('index');
    
    // หน้าเช็คชื่อ - attendance/create.blade.php
    Route::get('/check', [AttendanceController::class, 'create'])->name('check');
    Route::post('/store', [AttendanceController::class, 'store'])->name('store');
    
    // หน้าเช็คชื่อทั้งห้อง - attendance/class.blade.php
    Route::get('/class/{schedule}', [AttendanceController::class, 'bySchedule'])->name('class');
    Route::post('/class/{schedule}/check', [AttendanceController::class, 'checkAttendance'])->name('check-class');
    
    // แก้ไขการเช็คชื่อ - attendance/edit.blade.php
    Route::get('/{attendance}/edit', [AttendanceController::class, 'edit'])->name('edit');
    Route::put('/{attendance}', [AttendanceController::class, 'update'])->name('update');
    
    // หน้ารายงาน - attendance/report.blade.php
    Route::get('/report/student/{student}', [AttendanceController::class, 'studentReport'])->name('report.student');
    Route::get('/report/subject/{subject}', [AttendanceController::class, 'subjectReport'])->name('report.subject');
});

// ========================================
// ระบบให้คะแนน (Grades)
// ========================================
Route::prefix('grades')->name('grades.')->group(function () {
    // หน้ารายการคะแนน - grades/index.blade.php
    Route::get('/', [GradeController::class, 'index'])->name('index');
    
    // หน้าให้คะแนน - grades/create.blade.php
    Route::get('/add', [GradeController::class, 'create'])->name('add');
    Route::post('/store', [GradeController::class, 'store'])->name('store');
    
    // หน้าแก้ไขคะแนน - grades/edit.blade.php
    Route::get('/{grade}/edit', [GradeController::class, 'edit'])->name('edit');
    Route::put('/{grade}', [GradeController::class, 'update'])->name('update');
    
    // ลบคะแนน
    Route::delete('/{grade}', [GradeController::class, 'destroy'])->name('destroy');
    
    // หน้าให้คะแนนทั้งห้อง - grades/class.blade.php
    Route::get('/class/{subject}', [GradeController::class, 'classGrading'])->name('class');
    Route::post('/class/{subject}/store', [GradeController::class, 'storeClassGrades'])->name('store-class');
    
    // หน้ารายงาน - grades/report.blade.php
    Route::get('/report/student/{student}', [GradeController::class, 'studentReport'])->name('report.student');
    Route::get('/report/subject/{subject}', [GradeController::class, 'subjectReport'])->name('report.subject');
    
    // Export
    Route::get('/export/{subject}', [GradeController::class, 'export'])->name('export');
});

// ========================================
// ระบบข่าวสาร (News/Announcements)
// ========================================
Route::prefix('news')->name('news.')->group(function () {
    // หน้ารายการข่าว - news/index.blade.php
    Route::get('/', [AnnouncementController::class, 'index'])->name('index');
    
    // หน้าเพิ่มข่าว - news/create.blade.php
    Route::get('/add', [AnnouncementController::class, 'create'])->name('add');
    Route::post('/store', [AnnouncementController::class, 'store'])->name('store');
    
    // หน้ารายละเอียดข่าว - news/show.blade.php
    Route::get('/{announcement}', [AnnouncementController::class, 'show'])->name('show');
    
    // หน้าแก้ไขข่าว - news/edit.blade.php
    Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
    Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
    
    // ลบข่าว
    Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
    
    // ปักหมุด/ยกเลิกปักหมุด
    Route::post('/{announcement}/pin', [AnnouncementController::class, 'pin'])->name('pin');
    Route::post('/{announcement}/unpin', [AnnouncementController::class, 'unpin'])->name('unpin');
});

// Redirect announcements -> news (เพื่อความเข้ากันได้)
Route::get('/announcements', fn() => redirect()->route('news.index'));

// ========================================
// ระบบลงทะเบียนเรียน (Enrollments)
// ========================================
Route::prefix('enrollments')->name('enrollments.')->group(function () {
    // หน้ารายการลงทะเบียน - enrollments/index.blade.php
    Route::get('/', [EnrollmentController::class, 'index'])->name('index');
    
    // หน้าลงทะเบียนใหม่ - enrollments/create.blade.php
    Route::get('/register', [EnrollmentController::class, 'create'])->name('register');
    Route::post('/store', [EnrollmentController::class, 'store'])->name('store');
    
    // หน้ารายละเอียด - enrollments/show.blade.php
    Route::get('/{enrollment}', [EnrollmentController::class, 'show'])->name('show');
    
    // ถอนรายวิชา
    Route::post('/{enrollment}/drop', [EnrollmentController::class, 'drop'])->name('drop');
    Route::delete('/{enrollment}', [EnrollmentController::class, 'destroy'])->name('destroy');
});

// ========================================
// ตารางเรียน/ตารางสอน (Schedules)
// ========================================
Route::prefix('schedules')->name('schedules.')->group(function () {
    // หน้ารายการตาราง - schedules/index.blade.php
    Route::get('/', [ScheduleController::class, 'index'])->name('index');
    
    // หน้าสร้างตาราง - schedules/create.blade.php
    Route::get('/add', [ScheduleController::class, 'create'])->name('add');
    Route::post('/store', [ScheduleController::class, 'store'])->name('store');
    
    // หน้ารายละเอียด - schedules/show.blade.php
    Route::get('/{schedule}', [ScheduleController::class, 'show'])->name('show');
    
    // หน้าแก้ไข - schedules/edit.blade.php
    Route::get('/{schedule}/edit', [ScheduleController::class, 'edit'])->name('edit');
    Route::put('/{schedule}', [ScheduleController::class, 'update'])->name('update');
    
    // ลบ
    Route::delete('/{schedule}', [ScheduleController::class, 'destroy'])->name('destroy');
    
    // หน้าตารางตามวัน - schedules/by-day.blade.php
    Route::get('/day/{day}', [ScheduleController::class, 'byDay'])->name('by-day');
    
    // หน้าตารางตามห้อง - schedules/by-room.blade.php
    Route::get('/room/{room}', [ScheduleController::class, 'byRoom'])->name('by-room');
});

// ========================================
// กลุ่ม/ห้องเรียน (Groups)
// ========================================
Route::prefix('groups')->name('groups.')->group(function () {
    // หน้ารายการกลุ่ม - groups/index.blade.php
    Route::get('/', [GroupController::class, 'index'])->name('index');
    
    // หน้าเพิ่มกลุ่ม - groups/create.blade.php
    Route::get('/add', [GroupController::class, 'create'])->name('add');
    Route::post('/store', [GroupController::class, 'store'])->name('store');
    
    // หน้ารายละเอียด - groups/show.blade.php
    Route::get('/{group}', [GroupController::class, 'show'])->name('show');
    
    // หน้าแก้ไข - groups/edit.blade.php
    Route::get('/{group}/edit', [GroupController::class, 'edit'])->name('edit');
    Route::put('/{group}', [GroupController::class, 'update'])->name('update');
    
    // ลบ
    Route::delete('/{group}', [GroupController::class, 'destroy'])->name('destroy');
});

// ========================================
// API Routes (สำหรับ AJAX)
// ========================================
Route::prefix('api')->name('api.')->group(function () {
    // ดึงนักเรียนในกลุ่ม
    Route::get('/groups/{group}/students', function($groupId) {
        return \App\Models\Student::where('group_id', $groupId)
            ->select('id', 'first_name', 'last_name', 'student_code')
            ->get();
    })->name('groups.students');
    
    // ดึงตารางเรียน
    Route::get('/subjects/{subject}/schedules', function($subjectId) {
        return \App\Models\Schedule::where('subject_id', $subjectId)
            ->with('teacher:id,first_name,last_name', 'group:id,name')
            ->get();
    })->name('subjects.schedules');
});