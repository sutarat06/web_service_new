<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // แสดงรายการวิชาทั้งหมด
    public function index()
    {
        $subjects = [
            ['id' => 1, 'code' => 'MATH301', 'name' => 'คณิตศาสตร์ขั้นสูง', 'credits' => 3, 'teacher' => 'ดร.สมชาย ใจดี'],
            ['id' => 2, 'code' => 'PHYS201', 'name' => 'ฟิสิกส์ประยุกต์', 'credits' => 4, 'teacher' => 'ดร.สมหญิง วิทยา'],
            ['id' => 3, 'code' => 'CHEM202', 'name' => 'เคมีอินทรีย์', 'credits' => 3, 'teacher' => 'ดร.วิชัย สารคาม'],
            ['id' => 4, 'code' => 'ENG301', 'name' => 'ภาษาอังกฤษธุรกิจ', 'credits' => 2, 'teacher' => 'Ms. Sarah Johnson'],
        ];
        
        return view('subjects.index', compact('subjects'));
    }
    
    // แสดงหน้าเพิ่มวิชาใหม่
    public function create()
    {
        return view('subjects.create');
    }
    
    // บันทึกวิชาใหม่
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10',
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1|max:6',
            'teacher_id' => 'required|integer',
            'description' => 'nullable|string'
        ]);
        
        // บันทึกลงฐานข้อมูล (ตัวอย่าง)
        // Subject::create($request->all());
        
        return redirect()->route('subjects.index')->with('success', 'เพิ่มรายวิชาสำเร็จ!');
    }
    
    // แสดงรายละเอียดวิชา
    public function show($id)
    {
        $subject = [
            'id' => $id,
            'code' => 'MATH301',
            'name' => 'คณิตศาสตร์ขั้นสูง',
            'credits' => 3,
            'teacher' => 'ดร.สมชาย ใจดี',
            'description' => 'วิชาคณิตศาสตร์ระดับสูงสำหรับนักเรียนชั้นมัธยมศึกษาตอนปลาย',
            'students_count' => 45,
            'schedule' => 'จันทร์-พุธ-ศุกร์ 08:00-09:30'
        ];
        
        return view('subjects.show', compact('subject'));
    }
    
    // แสดงหน้าแก้ไขวิชา
    public function edit($id)
    {
        $subject = [
            'id' => $id,
            'code' => 'MATH301',
            'name' => 'คณิตศาสตร์ขั้นสูง',
            'credits' => 3,
            'teacher_id' => 1,
            'description' => 'วิชาคณิตศาสตร์ระดับสูง'
        ];
        
        return view('subjects.edit', compact('subject'));
    }
    
    // อัพเดทข้อมูลวิชา
    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:10',
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1|max:6',
            'teacher_id' => 'required|integer',
            'description' => 'nullable|string'
        ]);
        
        // อัพเดทในฐานข้อมูล
        // Subject::find($id)->update($request->all());
        
        return redirect()->route('subjects.index')->with('success', 'แก้ไขรายวิชาสำเร็จ!');
    }
    
    // ลบวิชา
    public function destroy($id)
    {
        // Subject::find($id)->delete();
        
        return redirect()->route('subjects.index')->with('success', 'ลบรายวิชาสำเร็จ!');
    }
}