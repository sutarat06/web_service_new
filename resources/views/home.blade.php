<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการโรงเรียนออนไลน์ - Smart School System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Inter", "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100%;
            overflow-x: hidden;
            box-sizing: border-box;
        }
        
        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .nav-brand {
            color: #667eea;
            font-size: 1.8rem;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-menu {
            display: flex;
            gap: 30px;
            list-style: none;
        }
        
        .nav-link {
            color: #333;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            padding: 10px 20px;
            border-radius: 25px;
            position: relative;
        }
        
        .nav-link:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 100px 20px 50px;
        }
        
        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" stop-color="%23ffffff" stop-opacity="0.1"/><stop offset="100%" stop-color="%23ffffff" stop-opacity="0"/></radialGradient></defs><circle cx="200" cy="200" r="100" fill="url(%23a)"/><circle cx="800" cy="300" r="150" fill="url(%23a)"/><circle cx="400" cy="700" r="120" fill="url(%23a)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-content {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 80px 60px;
            border-radius: 30px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.15);
            max-width: 900px;
            width: 90%;
            position: relative;
            z-index: 10;
        }
        
        .hero-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 30px;
            font-weight: 600;
            font-size: 0.95rem;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 25px;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 1.4rem;
            color: #666;
            margin-bottom: 50px;
            line-height: 1.6;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-buttons {
            display: flex;
            gap: 25px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }
        
        .btn {
            padding: 20px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 45px rgba(102, 126, 234, 0.5);
        }
        
        .btn-secondary {
            background: white;
            color: #333;
            border: 3px solid #e0e0e0;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .btn-secondary:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            border-color: #667eea;
            color: #667eea;
        }
        
        /* Features Grid */
        .features-section {
            padding: 100px 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 20px;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        
        .section-subtitle {
            text-align: center;
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 80px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            margin-bottom: 80px;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 50px 40px;
            border-radius: 25px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.2);
        }
        
        .feature-icon {
            font-size: 4rem;
            margin-bottom: 25px;
            display: block;
        }
        
        .feature-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 20px;
        }
        
        .feature-desc {
            color: #666;
            line-height: 1.7;
            font-size: 1.1rem;
        }
        
        /* Stats Section */
        .stats-section {
            padding: 100px 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }
        
        .stat-item {
            text-align: center;
            padding: 40px 20px;
        }
        
        .stat-number {
            font-size: 4rem;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            display: block;
        }
        
        .stat-label {
            font-size: 1.3rem;
            color: #666;
            font-weight: 600;
        }
        
        /* CTA Section */
        .cta-section {
            padding: 100px 20px;
            text-align: center;
        }
        
        .cta-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 80px 60px;
            border-radius: 30px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.15);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .cta-title {
            font-size: 3rem;
            font-weight: 800;
            color: #1a202c;
            margin-bottom: 25px;
        }
        
        .cta-desc {
            font-size: 1.3rem;
            color: #666;
            margin-bottom: 50px;
            line-height: 1.6;
        }
        
        /* Page Styles */
        .page {
            display: none;
            min-height: 100vh;
            padding-top: 80px;
        }
        
        .page.active {
            display: block;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 50px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 60px 40px;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            margin: 40px 20px 50px;
        }
        
        .page-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
        }
        
        .page-subtitle {
            font-size: 1.3rem;
            color: #666;
        }
        
        .back-section {
            text-align: center;
            padding: 60px 20px;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            border: none;
            cursor: pointer;
        }
        
        .back-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
            text-decoration: none;
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-content {
                padding: 50px 30px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 280px;
                justify-content: center;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a onclick="showPage('home')" class="nav-brand">
                🏫 Smart School
            </a>
            <ul class="nav-menu">
                <li><a onclick="showPage('home')" class="nav-link">หน้าหลัก</a></li>
                <li><a onclick="showPage('dashboard')" class="nav-link">ระบบจัดการ</a></li>
                <li><a onclick="showPage('about')" class="nav-link">เกี่ยวกับเรา</a></li>
                <li><a onclick="showPage('contact')" class="nav-link">ติดต่อ</a></li>
            </ul>
        </div>
    </nav>

    <!-- หน้าหลัก -->
    <div id="home" class="page active">
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <div class="hero-badge">
                    ✨ ระบบจัดการโรงเรียนยุคใหม่
                </div>
                
                <h1 class="hero-title">
                    Smart School System
                </h1>
                
                <p class="hero-subtitle">
                    ระบบจัดการโรงเรียนออนไลน์ที่ทันสมัย ครบครัน และใช้งานง่าย 
                    เพื่อการศึกษาที่มีประสิทธิภาพในยุคดิจิทัล
                </p>
                
                <div class="hero-buttons">
                    <button onclick="showPage('dashboard')" class="btn btn-primary">
                        🚀 เริ่มใช้งานระบบ
                    </button>
                    <button onclick="showPage('about')" class="btn btn-secondary">
                        📖 เรียนรู้เพิ่มเติม
                    </button>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <div class="container">
                <h2 class="section-title">ฟีเจอร์เด่น</h2>
                <p class="section-subtitle">
                    ระบบที่ออกแบบมาเพื่อตอบสนองทุกความต้องการของโรงเรียนสมัยใหม่
                </p>
                
                <div class="features-grid">
                    <div class="feature-card" onclick="showPage('dashboard')">
                        <span class="feature-icon">👨‍🎓</span>
                        <h3 class="feature-title">จัดการนักเรียน</h3>
                        <p class="feature-desc">
                            ระบบจัดการข้อมูลนักเรียนแบบครบวงจร ตั้งแต่การลงทะเบียน 
                            ติดตามผลการเรียน และการประเมินผล
                        </p>
                    </div>
                    
                    <div class="feature-card" onclick="showPage('dashboard')">
                        <span class="feature-icon">👩‍🏫</span>
                        <h3 class="feature-title">จัดการอาจารย์</h3>
                        <p class="feature-desc">
                            บริหารจัดการข้อมูลอาจารย์ ตารางสอน การมอบหมายงาน 
                            และการประเมินประสิทธิภาพการสอน
                        </p>
                    </div>
                    
                    <div class="feature-card" onclick="showPage('dashboard')">
                        <span class="feature-icon">📚</span>
                        <h3 class="feature-title">จัดการรายวิชา</h3>
                        <p class="feature-desc">
                            ระบบจัดการหลักสูตร รายวิชา ตารางเรียน และการจัดสรร
                            ทรัพยากรการเรียนการสอนอย่างมีประสิทธิภาพ
                        </p>
                    </div>
                    
                    <div class="feature-card" onclick="showPage('dashboard')">
                        <span class="feature-icon">📊</span>
                        <h3 class="feature-title">รายงานและสถิติ</h3>
                        <p class="feature-desc">
                            สร้างรายงานและวิเคราะห์ข้อมูลเชิงลึก เพื่อการตัดสินใจ
                            ที่มีประสิทธิภาพในการบริหารโรงเรียน
                        </p>
                    </div>
                    
                    <div class="feature-card" onclick="showPage('dashboard')">
                        <span class="feature-icon">💬</span>
                        <h3 class="feature-title">การสื่อสาร</h3>
                        <p class="feature-desc">
                            ระบบแจ้งข่าวสาร การสื่อสารระหว่างครู นักเรียน และผู้ปกครอง
                            แบบเรียลไทม์และมีประสิทธิภาพ
                        </p>
                    </div>
                    
                    <div class="feature-card" onclick="showPage('dashboard')">
                        <span class="feature-icon">🔒</span>
                        <h3 class="feature-title">ความปลอดภัย</h3>
                        <p class="feature-desc">
                            ระบบรักษาความปลอดภัยข้อมูลระดับสูง พร้อมการสำรองข้อมูล
                            และการควบคุมการเข้าถึงที่เข้มงวด
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <span class="stat-number">2,547</span>
                        <div class="stat-label">นักเรียนทั้งหมด</div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">156</span>
                        <div class="stat-label">อาจารย์</div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">89</span>
                        <div class="stat-label">รายวิชา</div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">15</span>
                        <div class="stat-label">ปีของความเชี่ยวชาญ</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2 class="cta-title">พร้อมเริ่มต้นแล้วหรือยัง?</h2>
                <p class="cta-desc">
                    เข้าสู่ระบบจัดการโรงเรียนที่จะเปลี่ยนวิธีการทำงานของคุณให้ดีขึ้น
                </p>
                <button onclick="showPage('dashboard')" class="btn btn-primary">
                    🎯 เข้าสู่ระบบจัดการ
                </button>
            </div>
        </section>
    </div>

    <!-- หน้า Dashboard -->
    <div id="dashboard" class="page">
        <div class="page-header">
            <h1 class="page-title">🏫 ระบบจัดการโรงเรียน</h1>
            <p class="page-subtitle">ระบบบริหารจัดการโรงเรียนแบบครบวงจร</p>
        </div>
        
        <div class="container">
            <div class="features-grid">
                <div class="feature-card" onclick="showPage('students')">
                    <span class="feature-icon">👨‍🎓</span>
                    <h3 class="feature-title">จัดการนักเรียน</h3>
                    <p class="feature-desc">จัดการข้อมูลนักเรียน ลงทะเบียนเรียน และติดตามผลการเรียน</p>
                </div>
                
                <div class="feature-card" onclick="showPage('teachers')">
                    <span class="feature-icon">👩‍🏫</span>
                    <h3 class="feature-title">จัดการอาจารย์</h3>
                    <p class="feature-desc">จัดการข้อมูลอาจารย์ ตารางสอน และการประเมินผล</p>
                </div>
                
                <div class="feature-card" onclick="showPage('courses')">
                    <span class="feature-icon">📚</span>
                    <h3 class="feature-title">จัดการรายวิชา</h3>
                    <p class="feature-desc">จัดการรายวิชา หลักสูตร และตารางเรียน</p>
                </div>
                
                <div class="feature-card" onclick="showPage('attendance')">
                    <span class="feature-icon">✅</span>
                    <h3 class="feature-title">เช็คชื่อ</h3>
                    <p class="feature-desc">บันทึกการเข้าเรียน ตรวจสอบการมาเรียนของนักเรียน</p>
                </div>
                
                <div class="feature-card" onclick="showPage('grades')">
                    <span class="feature-icon">📊</span>
                    <h3 class="feature-title">ให้คะแนน</h3>
                    <p class="feature-desc">บันทึกคะแนนและเกรด ประเมินผลการเรียนของนักเรียน</p>
                </div>
                
                <div class="feature-card" onclick="showPage('news')">
                    <span class="feature-icon">📢</span>
                    <h3 class="feature-title">ข่าวสาร</h3>
                    <p class="feature-desc">ประกาศและข่าวสาร แจ้งข้อมูลสำคัญแก่นักเรียนและผู้ปกครอง</p>
                </div>
            </div>
        </div>
        
        <div class="back-section">
            <button onclick="showPage('home')" class="back-btn">
                🏠 กลับหน้าหลัก
            </button>
        </div>
    </div>

    <!-- หน้าเกี่ยวกับเรา -->
    <div id="about" class="page">
        <div class="page-header">
            <h1 class="page-title">🌟 เกี่ยวกับเรา</h1>
            <p class="page-subtitle">ระบบจัดการโรงเรียนที่พัฒนาด้วยเทคโนโลยีล้ำสมัย</p>
        </div>
        
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">วิสัยทัศน์ของเรา</h2>
                <p class="cta-desc">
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
            <button onclick="showPage('home')" class="back-btn">
                🏠 กลับหน้าหลัก
            </button>
        </div>
    </div>

    <!-- หน้าติดต่อ -->
    <div id="contact" class="page">
        <div class="page-header">
            <h1 class="page-title">📞 ติดต่อเรา</h1>
            <p class="page-subtitle">พร้อมให้คำปรึกษาและสนับสนุนคุณตลอด 24 ชั่วโมง</p>
        </div>
        
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">ช่องทางการติดต่อ</h2>
                <p class="cta-desc">
                    ทีมงานของเราพร้อมให้บริการและตอบคำถามทุกข้อสงสัยเกี่ยวกับระบบ
                </p>
                
                <div class="features-grid" style="margin-top: 60px;">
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
            </div>
        </div>
        
        <div class="back-section">
            <button onclick="showPage('home')" class="back-btn">
                🏠 กลับหน้าหลัก
            </button>
        </div>
    </div>

    <!-- หน้าอื่นๆ (เหมือนเดิม) -->
    <div id="students" class="page">
        <div class="page-header">
            <h1 class="page-title">👨‍🎓 จัดการนักเรียน</h1>
            <p class="page-subtitle">จัดการข้อมูลและติดตามผลการเรียนของนักเรียน</p>
        </div>
        
        <div class="back-section">
            <button onclick="showPage('dashboard')" class="back-btn">
                🏠 กลับหน้า Dashboard
            </button>
        </div>
    </div>

    <div id="teachers" class="page">
        <div class="page-header">
            <h1 class="page-title">👩‍🏫 จัดการอาจารย์</h1>
            <p class="page-subtitle">จัดการข้อมูลอาจารย์และตารางสอน</p>
        </div>
        
        <div class="back-section">
            <button onclick="showPage('dashboard')" class="back-btn">
                🏠 กลับหน้า Dashboard
            </button>
        </div>
    </div>

    <div id="courses" class="page">
        <div class="page-header">
            <h1 class="page-title">📚 จัดการรายวิชา</h1>
            <p class="page-subtitle">จัดการรายวิชาและหลักสูตรการเรียน</p>
        </div>
        
        <div class="back-section">
            <button onclick="showPage('dashboard')" class="back-btn">
                🏠 กลับหน้า Dashboard
            </button>
        </div>
    </div>

    <div id="attendance" class="page">
        <div class="page-header">
            <h1 class="page-title">✅ เช็คชื่อนักเรียน</h1>
            <p class="page-subtitle">บันทึกการเข้าเรียนของนักเรียน</p>
        </div>
        
        <div class="back-section">
            <button onclick="showPage('dashboard')" class="back-btn">
                🏠 กลับหน้า Dashboard
            </button>
        </div>
    </div>

    <div id="grades" class="page">
        <div class="page-header">
            <h1 class="page-title">📊 ให้คะแนนนักเรียน</h1>
            <p class="page-subtitle">บันทึกคะแนนและประเมินผลการเรียน</p>
        </div>
        
        <div class="back-section">
            <button onclick="showPage('dashboard')" class="back-btn">
                🏠 กลับหน้า Dashboard
            </button>
        </div>
    </div>

    <div id="news" class="page">
        <div class="page-header">
            <h1 class="page-title">📢 ข่าวสารและประกาศ</h1>
            <p class="page-subtitle">ข่าวสารและประกาศสำคัญของโรงเรียน</p>
        </div>
        
        <div class="back-section">
            <button onclick="showPage('dashboard')" class="back-btn">
                🏠 กลับหน้า Dashboard
            </button>
        </div>
    </div>

    <script>
        function showPage(pageId) {
            // ซ่อนหน้าทั้งหมด
            const pages = document.querySelectorAll('.page');
            pages.forEach(page => page.classList.remove('active'));
            
            // แสดงหน้าที่เลือก
            document.getElementById(pageId).classList.add('active');
            
            // เลื่อนขึ้นด้านบน
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // เพิ่มเอฟเฟกต์ navbar เมื่อเลื่อนหน้า
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                navbar.style.boxShadow = '0 8px 30px rgba(0,0,0,0.15)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
            }
        });
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9902943cd5d98961',t:'MTc2MDczMzI5MS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
