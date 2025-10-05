<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مسار - نظام التتبع الوظيفي للخريجين</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #7C3AED;
            --primary-dark: #6D28D9;
            --secondary: #06B6D4;
            --accent: #F59E0B;
            --success: #10B981;
            --danger: #EF4444;
            --light: #F8FAFC;
            --dark: #1E293B;
            --gradient-1: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-2: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-3: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --gradient-4: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --card-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'El Messiri', sans-serif;
        }

        body {
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            min-height: 100vh;
            color: var(--light);
            overflow-x: hidden;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .particles {
            position: fixed;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: float 6s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(120deg); }
            66% { transform: translateY(10px) rotate(240deg); }
        }

        .main {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1rem;
            max-width: 1600px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .header {
            text-align: center;
            margin-bottom: 4rem;
            width: 100%;
            animation: slideDown 1s ease-out;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .logo {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .logo i {
            font-size: 3rem;
            color: white;
        }

        .brand {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .brand h1 {
            font-size: 3.5rem;
            font-weight: 700;
            background: linear-gradient(45deg, #fff, #e0f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .brand .tagline {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }

        .header-content {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 2.5rem;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--card-shadow);
            max-width: 900px;
            margin: 0 auto;
        }

        .header-content h2 {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
            color: white;
            font-weight: 700;
        }

        .header-content p {
            font-size: 1.3rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 1.5rem;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--accent);
            display: block;
        }

        .stat-label {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));
            gap: 3rem;
            width: 100%;
            margin-bottom: 4rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            height: 100%;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 0.8s ease-out;
            animation-fill-mode: both;
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .card:hover::before {
            transform: translateX(100%);
        }

        .card:nth-child(1) { 
            animation-delay: 0.2s; 
            border-top: 5px solid var(--secondary);
        }
        .card:nth-child(2) { 
            animation-delay: 0.4s; 
            border-top: 5px solid var(--accent);
        }
        .card:nth-child(3) { 
            animation-delay: 0.6s; 
            border-top: 5px solid var(--success);
        }

        .card:hover {
            transform: translateY(-20px) scale(1.03);
            box-shadow: 0 35px 60px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            padding: 2.5rem 2.5rem 1.5rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            position: relative;
        }

        .card-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card-1 .card-icon {
            background: var(--gradient-3);
        }

        .card-2 .card-icon {
            background: var(--gradient-2);
        }

        .card-3 .card-icon {
            background: var(--gradient-4);
        }

        .card-title {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .card-body {
            padding: 0 2.5rem 2.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-body p {
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            line-height: 1.8;
            flex-grow: 1;
        }

        .card-features {
            margin-bottom: 2rem;
        }

        .card-feature {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.8rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .card-feature i {
            color: var(--accent);
        }

        .card-actions {
            display: flex;
            gap: 1rem;
            margin-top: auto;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            padding: 1.2rem 2rem;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            flex: 1;
            text-align: center;
            font-size: 1.1rem;
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(255,255,255,0.2), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn:hover::before {
            opacity: 1;
        }

        .btn-primary {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            width: 100%;
            max-width: 1200px;
            margin: 3rem 0;
        }

        .feature {
            background: rgba(255, 255, 255, 0.1);
            padding: 2.5rem;
            border-radius: 25px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }

        .feature:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
        }

        .feature i {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, var(--secondary), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .feature h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: white;
        }

        .feature p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.7;
        }

        .footer {
            text-align: center;
            margin-top: 4rem;
            padding: 2.5rem;
            width: 100%;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 30px 30px 0 0;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .cards-container {
                grid-template-columns: 1fr;
            }
            
            .brand h1 {
                font-size: 2.5rem;
            }
            
            .header-content h2 {
                font-size: 1.8rem;
            }
            
            .card-actions {
                flex-direction: column;
            }
            
            .stats {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="particles" id="particles"></div>
    
    <section class="main">
        <div class="header">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="brand">
                    <h1>مسار</h1>
                    <div class="tagline">نظام التتبع الوظيفي للخريجين</div>
                </div>
            </div>
            
            <div class="header-content">
                <h2>ارتقِ بمسيرتك المهنية مع منصتنا المتكاملة</h2>
                <p>نظام "مسار" هو جسر الوصل بين الخريجين وسوق العمل، حيث نضمن متابعة دقيقة لتطور مسارك الوظيفي وتقديم إحصائيات قيمة للجامعات وجهات العمل.</p>
                
                <div class="stats">
                    <div class="stat">
                        <span class="stat-number">15,000+</span>
                        <span class="stat-label">خريج مسجل</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">92%</span>
                        <span class="stat-label">نسبة التوظيف</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">350+</span>
                        <span class="stat-label">شريك توظيف</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="cards-container">
            <div class="card card-1">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="card-title">الخريجون</h3>
                </div>
                <div class="card-body">
                    <p>انضم إلى آلاف الخريجين الذين وجدوا فرصهم المثالية من خلال منصتنا. أنشئ سيرتك الذاتية التفاعلية وتابع تطور مسارك المهني.</p>
                    
                    <div class="card-features">
                        <div class="card-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>بناء سيرة ذاتية تفاعلية</span>
                        </div>
                        <div class="card-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>تتبع المسار الوظيفي</span>
                        </div>
                        <div class="card-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>فرص عمل مخصصة</span>
                        </div>
                    </div>
                    
                    <div class="card-actions">
                        <a href="student/login.php" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> دخول الخريجين
                        </a>
                        <a href="student/signup.php" class="btn btn-secondary">
                            <i class="fas fa-user-plus"></i> حساب جديد
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card card-2">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3 class="card-title">مشرفو الجامعات</h3>
                </div>
                <div class="card-body">
                    <p>تابع أداء خريجيك وقيّم تأثير برامجك التعليمية. احصل على تقارير مفصلة تساعد في تطوير الخطط الدراسية.</p>
                    
                    <div class="card-features">
                        <div class="card-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>تقارير أداء الخريجين</span>
                        </div>
                        <div class="card-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>إحصائيات التوظيف</span>
                        </div>
                        <div class="card-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>تقييم البرامج الأكاديمية</span>
                        </div>
                    </div>
                    
                    <div class="card-actions">
                        <a href="college/login.php" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> دخول المشرفين
                        </a>
                        <a href="college/signup.php" class="btn btn-secondary">
                            <i class="fas fa-user-plus"></i> حساب جديد
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card card-3">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="card-title">جهات التوظيف</h3>
                </div>
                <div class="card-body">
                    <p>ابحث عن المواهب المناسبة لشركتك من بين آلاف الخريجين المؤهلين. وفر وقتك ومواردك مع نظام التوظيف الذكي.</p>
                    
                    <div class="card-features">
                        <div class="card-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>بحث متقدم عن المواهب</span>
                        </div>
                        <div class="card-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>تقارير كفاءة الخريجين</span>
                        </div>
                        <div class="card-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>نشر فرص العمل</span>
                        </div>
                    </div>
                    
                    <div class="card-actions">
                        <a href="work/login.php" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> دخول جهات العمل
                        </a>
                        <a href="work/signup.php" class="btn btn-secondary">
                            <i class="fas fa-user-plus"></i> حساب جديد
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="features">
            <div class="feature">
                <i class="fas fa-chart-network"></i>
                <h3>تتبع ذكي</h3>
                <p>نظام متكامل لمتابعة المسار الوظيفي للخريجين بدقة واحترافية</p>
            </div>
            <div class="feature">
                <i class="fas fa-analytics"></i>
                <h3>تحليلات متقدمة</h3>
                <p>تقديم إحصائيات وتحليلات قيمة للجامعات وجهات العمل</p>
            </div>
            <div class="feature">
                <i class="fas fa-handshake-alt"></i>
                <h3>شراكات استراتيجية</h3>
                <p>ربط مباشر بين الخريجين وأفضل فرص العمل في السوق</p>
            </div>
        </div>
        
        <div class="footer">
            <p>© 2023 نظام مسار - جميع الحقوق محفوظة | تم تطويره لخدمة الخريجين والجامعات وسوق العمل</p>
        </div>
    </section>

    <script>
        // إنشاء الجسيمات المتحركة في الخلفية
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // أحجام وألوان عشوائية
                const size = Math.random() * 60 + 10;
                const opacity = Math.random() * 0.4 + 0.1;
                const color = `rgba(255, 255, 255, ${opacity})`;
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.background = color;
                
                // مواقع عشوائية
                const posX = Math.random() * 100;
                const posY = Math.random() * 100;
                const delay = Math.random() * 15;
                
                particle.style.right = `${posX}%`;
                particle.style.top = `${posY}%`;
                particle.style.animationDelay = `${delay}s`;
                
                particlesContainer.appendChild(particle);
            }
        });
    </script>
</body>
</html>