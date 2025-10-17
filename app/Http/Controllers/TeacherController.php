<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    // แสดงรายการอาจารย์ทั้งหมด
    public function index()
    {
        $teachers = [
            ['id' => 1, 'name' => 'ดร.สมชาย ใจดี', 'department' => 'คณิตศาสตร์', 'email' => 'somchai@school.com', 'phone' => '081-234-5678'],
            ['id' => 2, 'name' => 'ดร.สมหญิng วิทยา', 'department' => 'ฟิสิกส์', 'email' => 'somying@school.com', 'phone' => '081-234-5679'],
            ['id' => 3, 'name' => 'ดร.วิชัย สารคาม', 'department' => 'เคมี', 'email' => 'wichai@school.com', 'phone' => '081-234-5680'],
            ['id' => 4, 'name' => 'Ms. Sarah Johnson', 'department' => 'ภาษาอังกฤษ', 'email' => 'sarah@school.com', 'phone' => '081-234-5681'],
        ];
        
        return view('teachers.index', compact('teachers'));
    }
    
    // แสดงหน้าเพิ่มอาจารย์ใหม่
    public function create()
    {
        $departments = ['คณิตศาสตร์', 'ฟิสิกส์', 'เคมี', 'ชีววิทยา', 'ภาษาอังกฤษ', 'ภาษาไทย', 'สังคมศึกษา'];
        
        return view('teachers.create', compact('departments'));
    }
    
    // บันทึกอาจารย์ใหม่
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers',
            'phone' => 'required|string|max:20',
            'department' => 'required|string|max:100',
            'qualification' => 'nullable|string',
            'experience' => 'nullable|integer|min:0',
            'address' => 'nullable|string'
        ]);
        
        // บันทึกลงฐานข้อมูล
        // Teacher::create($request->all());
        
        return redirect()->route('teachers.index')->with('success', 'เพิ่มข้อมูลอาจารย์สำเร็จ!');
    }
    
    // แสดงรายละเอียดอาจารย์
    public function show($id)
    {
        $teacher = [
            'id' => $id,
            'name' => 'ดร.สมชาย ใจดี',
            'department' => 'คณิตศาสตร์',
            'email' => 'somchai@school.com',
            'phone' => '081-234-5678',
            'qualification' => 'ปริญญาเอก คณิตศาสตร์ประยุกต์',
            'experience' => 15,
            'subjects' => ['คณิตศาสตร์ขั้นสูง', 'แคลคูลัส', 'สถิติ'],
            'students_count' => 120
        ];
        
        return view('teachers.show', compact('teacher'));
    }
    
    // แสดงหน้าแก้ไขอาจารย์
    public function edit($id)
    {
        $teacher = [
            'id' => $id,
            'name' => 'ดร.สมชาย ใจดี',
            'email' => 'somchai@school.com',
            'phone' => '081-234-5678',
            'department' => 'คณิตศาสตร์',
            'qualification' => 'ปริญญาเอก คณิตศาสตร์ประยุกต์',
            'experience' => 15
        ];
        
        $departments = ['คณิตศาสตร์', 'ฟิสิกส์', 'เคมี', 'ชีววิทยา', 'ภาษาอังกฤษ'];
        
        return view('teachers.edit', compact('teacher', 'departments'));
    }
    
    // อัพเดทข้อมูลอาจารย์
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,'.$id,
            'phone' => 'required|string|max:20',
            'department' => 'required|string|max:100',
            'qualification' => 'nullable|string',
            'experience' => 'nullable|integer|min:0'
        ]);
        
        // อัพเดทในฐานข้อมูล
        // Teacher::find($id)->update($request->all());
        
        return redirect()->route('teachers.index')->with('success', 'แก้ไขข้อมูลอาจารย์สำเร็จ!');
    }
    
    // ลบอาจารย์
    public function destroy($id)
    {
        // Teacher::find($id)->delete();
        
        return redirect()->route('teachers.index')->with('success', 'ลบข้อมูลอาจารย์สำเร็จ!');
    }
    
    // แสดงตารางสอนของอาจารย์
    public function schedule($id)
    {
        $teacher = ['id' => $id, 'name' => 'ดร.สมชาย ใจดี'];
        
        $schedule = [
            'monday' => [
                ['time' => '08:00-09:30', 'subject' => 'คณิตศาสตร์ขั้นสูง', 'room' => 'A101'],
                ['time' => '13:00-14:30', 'subject' => 'แคลคูลัส', 'room' => 'A102']
            ],
            'tuesday' => [
                ['time' => '09:45-11:15', 'subject' => 'สถิติ', 'room' => 'A103']
            ],
            // ... วันอื่นๆ
        ];
        
        return view('teachers.schedule', compact('teacher', 'schedule'));
    }
}