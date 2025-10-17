@extends('layouts.app')

@section('title', 'ระบบจัดการโรงเรียน - Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">🏫 ระบบจัดการโรงเรียน</h1>
    <p class="page-subtitle">ระบบบริหารจัดการโรงเรียนแบบครบวงจร</p>
</div>

<div class="container">
    <div class="features-grid">
        <a href="{{ route('students.index') }}" class="feature-card" style="text-decoration: none;">
            <span class="feature-icon">👨‍🎓</span>
            <h3 class="feature-title">จัดการนักเรียน</h3>
            <p class="feature-desc">จัดการข้อมูลนักเรียน ลงทะเบียนเรียน และติดตามผลการเรียน</p>
        </a>
        
        <a href="{{ route('teachers.index') }}" class="feature-card" style="text-decoration: none;">
            <span class="feature-icon">👩‍🏫</span>
            <h3 class="feature-title">จัดการอาจารย์</h3>
            <p class="feature-desc">จัดการข้อมูลอาจารย์ ตารางสอน และการประเมินผล</p>
        </a>
        
        <a href="{{ route('subjects.index') }}" class="feature-card" style="text-decoration: none;">
            <span class="feature-icon">📚</span>
            <h3 class="feature-title">จัดการรายวิชา</h3>
            <p class="feature-desc">จัดการรายวิชา หลักสูตร และตารางเรียน</p>
        </a>
        
        <a href="{{ route('attendance.index') }}" class="feature-card" style="text-decoration: none;">
            <span class="feature-icon">✅</span>
            <h3 class="feature-title">เช็คชื่อ</h3>
            <p class="feature-desc">บันทึกการเข้าเรียน ตรวจสอบการมาเรียนของนักเรียน</p>
        </a>
        
        <a href="{{ route('grades.index') }}" class="feature-card" style="text-decoration: none;">
            <span class="feature-icon">📊</span>
            <h3 class="feature-title">ให้คะแนน</h3>
            <p class="feature-desc">บันทึกคะแนนและเกรด ประเมินผลการเรียนของนักเรียน</p>
        </a>
        
        <a href="{{ route('news.index') }}" class="feature-card" style="text-decoration: none;">
            <span class="feature-icon">📢</span>
            <h3 class="feature-title">ข่าวสาร</h3>
            <p class="feature-desc">ประกาศและข่าวสาร แจ้งข้อมูลสำคัญแก่นักเรียนและผู้ปกครอง</p>
        </a>
    </div>
</div>

<div class="back-section">
    <a href="{{ route('home') }}" class="back-btn">
        🏠 กลับหน้าหลัก
    </a>
</div>
@endsection