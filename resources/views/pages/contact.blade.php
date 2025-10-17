@extends('layouts.app')

@section('title', 'ติดต่อเรา - Smart School System')

@section('content')
<div class="page-header">
    <h1 class="page-title">📞 ติดต่อเรา</h1>
    <p class="page-subtitle">พร้อมให้คำปรึกษาและสนับสนุนคุณตลอด 24 ชั่วโมง</p>
</div>

<div class="container">
    <div style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); padding: 80px 60px; border-radius: 30px; box-shadow: 0 30px 80px rgba(0,0,0,0.15); max-width: 1000px; margin: 0 auto;">
        
        @if(session('success'))
        <div style="background: #4ade80; color: white; padding: 20px; border-radius: 15px; margin-bottom: 30px; text-align: center; font-weight: 600;">
            ✅ {{ session('success') }}
        </div>
        @endif

        <h2 style="font-size: 3rem; font-weight: 800; color: #1a202c; text-align: center; margin-bottom: 25px;">ช่องทางการติดต่อ</h2>
        <p style="font-size: 1.3rem; color: #666; margin-bottom: 50px; line-height: 1.6; text-align: center;">
            ทีมงานของเราพร้อมให้บริการและตอบคำถามทุกข้อสงสัยเกี่ยวกับระบบ
        </p>
        
        <div class="features-grid" style="margin-top: 60px; margin-bottom: 60px;">
            <div class="feature-card">
                <span class="feature-icon">📧</span>
                <h3 class="feature-title">อีเมล</h3>
                <p class="feature-desc">support@smartschool.com<br>info@smartschool.com</p>
            </div>
            
            <div class="feature-card">
                <span class="feature-icon">📱</span>
                <h3 class="feature-title">โทรศัพท์</h3>
                <p class="feature-desc">02-123-4567<br>089-123-4567</p>
            </div>
            
            <div class="feature-card">
                <span class="feature-icon">🏢</span>
                <h3 class="feature-title">ที่อยู่</h3>
                <p class="feature-desc">123 ถนนเทคโนโลยี แขวงนวัตกรรม<br>เขตดิจิทัล กรุงเทพฯ 10110</p>
            </div>
        </div>

        <!-- ฟอร์มติดต่อ -->
        <div style="max-width: 600px; margin: 0 auto; padding: 40px; background: #f8f9fa; border-radius: 20px;">
            <h3 style="text-align: center; margin-bottom: 30px; color: #1a202c; font-size: 1.8rem;">ส่งข้อความถึงเรา</h3>
            
            <form action="{{ route('contact.send') }}" method="POST">
                @csrf
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">ชื่อ-นามสกุล</label>
                    <input type="text" name="name" required 
                           style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;"
                           placeholder="กรอกชื่อ-นามสกุล">
                    @error('name')
                        <span style="color: red; font-size: 0.9rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">อีเมล</label>
                    <input type="email" name="email" required 
                           style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;"
                           placeholder="your@email.com">
                    @error('email')
                        <span style="color: red; font-size: 0.9rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">หัวข้อ</label>
                    <input type="text" name="subject" required 
                           style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;"
                           placeholder="หัวข้อที่ต้องการสอบถาม">
                    @error('subject')
                        <span style="color: red; font-size: 0.9rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">ข้อความ</label>
                    <textarea name="message" rows="5" required 
                              style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; resize: vertical;"
                              placeholder="รายละเอียดที่ต้องการสอบถาม..."></textarea>
                    @error('message')
                        <span style="color: red; font-size: 0.9rem;">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 1.1rem;">
                    📧 ส่งข้อความ
                </button>
            </form>
        </div>
    </div>
</div>

<div class="back-section">
    <a href="{{ route('home') }}" class="back-btn">
        🏠 กลับหน้าหลัก
    </a>
</div>
@endsection