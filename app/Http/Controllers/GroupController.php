<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GroupController extends Controller
{
    // แสดงรายการกลุ่ม/ห้องเรียนทั้งหมด
    public function index()
    {
        $groups = [
            ['id' => 1, 'name' => 'ม.4/1', 'level' => 'มัธยมศึกษาตอนปลาย', 'students_count' => 35, 'homeroom_teacher' => 'ครูสมชาย'],
            ['id' => 2, 'name' => 'ม.4/2', 'level' => 'มัธยมศึกษาตอนปลาย', 'students_count' => 32, 'homeroom_teacher' => 'ครูสมหญิง'],
            ['id' => 3, 'name' => 'ม.5/1', 'level' => 'มัธยมศึกษาตอนปลาย', 'students_count' => 38, 'homeroom_teacher' => 'ครูวิชัย'],
            ['id' => 4, 'name' => 'ม.6/1', 'level' => 'มัธยมศึกษาตอนปลาย', 'students_count' => 30, 'homeroom_teacher' => 'ครูสาราห์'],
        ];
        
        return view('groups.index', compact('groups'));
    }
    
    // แสดงหน้าเพิ่มกลุ่มใหม่
    public function create()
    {
        $levels = ['มัธยมศึกษาตอนต้น', 'มัธยมศึกษาตอนปลาย'];
        $teachers = [
            ['id' => 1, 'name' => 'ครูสมชาย ใจดี'],
            ['id' => 2, 'name' => 'ครูสมหญิง วิทยา'],
            ['id' => 3, 'name' => 'ครูวิชัย สารคาม']
        ];
        
        return view('groups.create', compact('levels', 'teachers'));
    }
    
    // บันทึกกลุ่มใหม่
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'level' => 'required|string',
            'homeroom_teacher_id' => 'required|integer',
            'max_students' => 'required|integer|min:1|max:50',
            'description' => 'nullable|string'
        ]);
        
        // บันทึกลงฐานข้อมูล
        // Group::create($request->all());
        
        return redirect()->route('groups.index')->with('success', 'เพิ่มกลุ่มเรียนสำเร็จ!');
    }
    
    // แสดงรายละเอียดกลุ่ม
    public function show($id)
    {
        $group = [
            'id' => $id,
            'name' => 'ม.4/1',
            'level' => 'มัธยมศึกษาตอนปลาย',
            'homeroom_teacher' => 'ครูสมชาย ใจดี',
            'students_count' => 35,
            'max_students' => 40,
            'subjects' => ['คณิตศาสตร์', 'ฟิสิกส์', 'เคมี', 'ภาษาอังกฤษ']
        ];
        
        $students = [
            ['id' => 1, 'name' => 'นายสมศักดิ์ ดีใจ', 'student_id' => '2024001'],
            ['id' => 2, 'name' => 'นางสาวสมใส ใสใจ', 'student_id' => '2024002'],
            ['id' => 3, 'name' => 'นายวิชัย เก่งมาก', 'student_id' => '2024003'],
        ];
        
        return view('groups.show', compact('group', 'students'));
    }
    
    // แสดงหน้าแก้ไขกลุ่ม
    public function edit($id)
    {
        $group = [
            'id' => $id,
            'name' => 'ม.4/1',
            'level' => 'มัธยมศึกษาตอนปลาย',
            'homeroom_teacher_id' => 1,
            'max_students' => 40,
            'description' => 'ห้องเรียนวิทย์-คณิต'
        ];
        
        $levels = ['มัธยมศึกษาตอนต้น', 'มัธยมศึกษาตอนปลาย'];
        $teachers = [
            ['id' => 1, 'name' => 'ครูสมชาย ใจดี'],
            ['id' => 2, 'name' => 'ครูสมหญิง วิทยา']
        ];
        
        return view('groups.edit', compact('group', 'levels', 'teachers'));
    }
    
    // อัพเดทข้อมูลกลุ่ม
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'level' => 'required|string',
            'homeroom_teacher_id' => 'required|integer',
            'max_students' => 'required|integer|min:1|max:50',
            'description' => 'nullable|string'
        ]);
        
        // อัพเดทในฐานข้อมูล
        // Group::find($id)->update($request->all());
        
        return redirect()->route('groups.index')->with('success', 'แก้ไขกลุ่มเรียนสำเร็จ!');
    }
    
    // ลบกลุ่ม
    public function destroy($id)
    {
        // Group::find($id)->delete();
        
        return redirect()->route('groups.index')->with('success', 'ลบกลุ่มเรียนสำเร็จ!');
    }
    
    // แสดงตารางเรียนของกลุ่ม
    public function schedule($id)
    {
        $group = ['id' => $id, 'name' => 'ม.4/1'];
        
        $schedule = [
            'monday' => [
                ['time' => '08:00-09:30', 'subject' => 'คณิตศาสตร์', 'teacher' => 'ครูสมชาย', 'room' => 'A101'],
                ['time' => '09:45-11:15', 'subject' => 'ฟิสิกส์', 'teacher' => 'ครูสมหญิง', 'room' => 'B201']
            ],
            // ... วันอื่นๆ
        ];
        
        return view('groups.schedule', compact('group', 'schedule'));
    }
    
    // จัดการนักเรียนในกลุ่ม
    public function manageStudents($id)
    {
        $group = ['id' => $id, 'name' => 'ม.4/1'];
        
        $currentStudents = [
            ['id' => 1, 'name' => 'นายสมศักดิ์ ดีใจ', 'student_id' => '2024001'],
            ['id' => 2, 'name' => 'นางสาวสมใส ใสใจ', 'student_id' => '2024002']
        ];
        
        $availableStudents = [
            ['id' => 3, 'name' => 'นายวิชัย เก่งมาก', 'student_id' => '2024003'],
            ['id' => 4, 'name' => 'นางสาวสุดา ขยันเรียน', 'student_id' => '2024004']
        ];
        
        return view('groups.manage-students', compact('group', 'currentStudents', 'availableStudents'));
    }
}