
@extends('layouts.app')

@section('title', 'เกี่ยวกับเรา - Smart School System')

@section('content')
<div class="page-header">
    <h1 class="page-title">🌟 เกี่ยวกับเรา</h1>
    <p class="page-subtitle">ระบบจัดการโรงเรียนที่พัฒนาด้วยเทคโนโลยีล้ำสมัย</p>
</div>

<div class="container">
    <div style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); padding: 80px 60px; border-radius: 30px; box-shadow: 0 30px 80px rgba(0,0,0,0.15); max-width: 1000px; margin: 0 auto;">
        <h2 style="font-size: 3rem; font-weight: 800; color: #1a202c; text-align: center; margin-bottom: 25px;">วิสัยทัศน์ของเรา</h2>
        <p style="font-size: 1.3rem; color: #666; margin-bottom: 50px; line-height: 1.6; text-align: center;">
            เราต้องการสร้างระบบจัดการโรงเรียนที่ทันสมัย ใช้งานง่าย และตอบสนองความต้องการ
            ของโรงเรียนในยุคดิจิทัล เพื่อให้การศึกษามีประสิทธิภาพและคุณภาพสูงสุด
        </p>
        
        <div class="features-grid" style="margin-top: 60px;">
            <div class="feature-card">
<span class="feature-icon">🎯</span>
                <h3 class="feature-title">เป้าหมาย</h3>
                <p class="feature-desc">พัฒนาระบบที่ช่วยให้การบริหารจัดการโรงเรียนมีประสิทธิภาพสูงสุด</p>
            </div>
            
            <div class="feature-card">
                <span class="feature-icon">💡</span>
                <h3 class="feature-title">นวัตกรรม</h3>
                <p class="feature-desc">ใช้เทคโนโลยีล้ำสมัยเพื่อสร้างประสบการณ์การใช้งานที่ดีที่สุด</p>
            </div>
            
            <div class="feature-card">
                <span class="feature-icon">🤝</span>
                <h3 class="feature-title">การสนับสนุน</h3>
                <p class="feature-desc">ให้การสนับสนุนและพัฒนาระบบอย่างต่อเนื่องเพื่อความสำเร็จของลูกค้า</p>
            </div>
        </div>
    </div>
</div>

<div class="back-section">
    <a href="{{ route('home') }}" class="back-btn">
        🏠 กลับหน้าหลัก
    </a>
</div>
@endsection
