<?php
require_once("../public/config.php");
session_start();
if(isset($_SESSION['student_info']) ){
    $user_info = $_SESSION['student_info'];
    
    // جلب التقارير
    $q_reports = "SELECT * FROM report WHERE stud_id = :id";
    $stmt_reports = $pdo->prepare($q_reports);
    $stmt_reports->bindParam("id", $user_info['Id']);
    $stmt_reports->execute();
    $reports = $stmt_reports->fetchAll();
    
    // جلب الوظائف
    $q_jobs = "SELECT * FROM jobs";
    $stmt_jobs = $pdo->prepare($q_jobs);
    $stmt_jobs->execute();
    $jobs = $stmt_jobs->fetchAll();
    
    // جلب طلبات التقديم
    $q_applications = "SELECT * FROM `apply` WHERE stud_id = :id";
    $stmt_applications = $pdo->prepare($q_applications);
    $stmt_applications->bindParam("id", $user_info['Id']);
    $stmt_applications->execute();
    $applications = $stmt_applications->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مسار - <?= $user_info['name'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #8B5CF6;
            --primary-dark: #7C3AED;
            --secondary: #06B6D4;
            --accent: #F59E0B;
            --success: #10B981;
            --danger: #EF4444;
            --light: #F8FAFC;
            --dark: #1E293B;
            --gradient-hero: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-card: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0.05) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent), var(--secondary));
            --card-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            --transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'El Messiri', sans-serif;
        }

        body {
            background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            color: var(--light);
            overflow-x: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 8s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-30px) rotate(120deg); }
            66% { transform: translateY(15px) rotate(240deg); }
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 28px;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.8rem 4rem;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(25px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1.2rem;
        }

        .user-avatar {
            width: 70px;
            height: 70px;
            background: var(--gradient-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
            transition: var(--transition);
        }

        .user-avatar:hover {
            transform: scale(1.1) rotate(10deg);
        }

        .user-details h3 {
            font-size: 1.6rem;
            margin-bottom: 0.4rem;
            font-weight: 700;
        }

        .user-details p {
            opacity: 0.9;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            padding: 1.2rem 2.5rem;
            border-radius: 18px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.25);
            color: white;
            border: 1px solid rgba(239, 68, 68, 0.35);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.15);
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.35);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.25);
        }

        .hero-section {
            padding: 5rem 4rem;
            max-width: 1600px;
            margin: 0 auto;
        }

        .hero-content {
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
        }

        .hero-badge {
            display: inline-block;
            padding: 0.8rem 2rem;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50px;
            font-size: 1.1rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .hero-title {
            font-size: 4.5rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, #fff, #e0f2fe, #a5f3fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.1;
            font-weight: 800;
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .hero-subtitle {
            font-size: 2.2rem;
            margin-bottom: 2rem;
            color: white;
            font-weight: 600;
        }

        .hero-description {
            font-size: 1.4rem;
            line-height: 1.8;
            opacity: 0.9;
            margin-bottom: 3rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            margin-top: 4rem;
        }

        .stat-card {
            padding: 2.5rem 2rem;
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            text-align: center;
            transition: var(--transition);
            box-shadow: var(--card-shadow);
        }

        .stat-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.18);
        }

        .stat-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: var(--gradient-accent);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #fff, #e0f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
            font-weight: 500;
        }

        .content-section {
            padding: 4rem;
            max-width: 1600px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 2.8rem;
            margin-bottom: 3rem;
            text-align: center;
            background: linear-gradient(45deg, #fff, #e0f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .cards-grid {
            display: grid;
            gap: 3rem;
            margin-bottom: 5rem;
        }

        .main-card {
            padding: 3rem;
            background: var(--gradient-card);
            backdrop-filter: blur(25px);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: var(--card-shadow);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid rgba(255, 255, 255, 0.15);
        }

        .card-header i {
            font-size: 2.8rem;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-header h3 {
            font-size: 2.2rem;
            color: white;
            font-weight: 700;
        }

        .items-container {
            display: grid;
            gap: 2rem;
        }

        .item-card {
            padding: 2.5rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .item-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.05), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .item-card:hover::before {
            transform: translateX(100%);
        }

        .item-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .item-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .item-meta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .meta-tag {
            padding: 0.7rem 1.2rem;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .tag-success {
            background: rgba(16, 185, 129, 0.25);
            color: #A7F3D0;
            border: 1px solid rgba(16, 185, 129, 0.35);
        }

        .tag-warning {
            background: rgba(245, 158, 11, 0.25);
            color: #FDE68A;
            border: 1px solid rgba(245, 158, 11, 0.35);
        }

        .tag-danger {
            background: rgba(239, 68, 68, 0.25);
            color: #FECACA;
            border: 1px solid rgba(239, 68, 68, 0.35);
        }

        .tag-info {
            background: rgba(6, 182, 212, 0.25);
            color: #A5F3FC;
            border: 1px solid rgba(6, 182, 212, 0.35);
        }

        .item-content {
            margin-bottom: 2rem;
            line-height: 1.7;
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .item-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        .item-date {
            opacity: 0.8;
            font-size: 1rem;
            font-weight: 500;
        }

        .btn-action {
            padding: 1rem 2rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
        }

        .btn-action:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .empty-state {
            text-align: center;
            padding: 5rem 3rem;
            opacity: 0.7;
        }

        .empty-state i {
            font-size: 5rem;
            margin-bottom: 2rem;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 1.4rem;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .nav {
                padding: 1.5rem;
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .hero-section {
                padding: 3rem 1.5rem;
            }
            
            .hero-title {
                font-size: 3rem;
            }
            
            .hero-subtitle {
                font-size: 1.8rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
            
            .content-section {
                padding: 2rem 1.5rem;
            }
            
            .item-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .item-footer {
                flex-direction: column;
                gap: 1.5rem;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="floating-shapes" id="floatingShapes"></div>
    
    <nav class="nav glass-effect">
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="user-details">
                <h3>مرحباً، <?= $user_info['name'] ?></h3>
                <p>@<?= $user_info['username'] ?></p>
            </div>
        </div>
        <form action="logout.php" method="post">
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
            </button>
        </form>
    </nav>

    <section class="hero-section">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-rocket"></i> نظام التتبع الوظيفي المتكامل
            </div>
            <h1 class="hero-title">مسار</h1>
            <h2 class="hero-subtitle">أهلاً بك <?= $user_info['name'] ?> 👋</h2>
            <p class="hero-description">
                نرحب بك في منصتك الشاملة لتطوير مسارك المهني. من خلال نظام "مسار"، يمكنك متابعة تقييمات مشرفيك، 
                استكشاف فرص العمل المناسبة، والتقديم على الوظائف التي تتوافق مع مهاراتك وتخصصك الأكاديمي.
            </p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-number"><?= count($reports) ?></div>
                    <div class="stat-label">التقارير</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-number"><?= count($jobs) ?></div>
                    <div class="stat-label">الوظائف</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-number"><?= count($applications) ?></div>
                    <div class="stat-label">طلبات التقديم</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stat-number"><?= $user_info['avg'] ?? '0' ?></div>
                    <div class="stat-label">المعدل التراكمي</div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section">
        <h2 class="section-title">التقارير والتقييمات</h2>
        <div class="cards-grid">
            <div class="main-card">
                <div class="card-header">
                    <i class="fas fa-file-signature"></i>
                    <h3>التقارير الواردة</h3>
                </div>
                
                <div class="items-container">
                    <?php if($reports): ?>
                        <?php foreach($reports as $report): ?>
                        <div class="item-card">
                            <div class="item-header">
                                <div style="flex: 1;">
                                    <h4 class="item-title">تقرير من <?= $report['college_name'] ?></h4>
                                    <div class="item-meta">
                                        <span class="meta-tag <?= $report['rate'] == 'جيد' ? 'tag-success' : 'tag-danger' ?>">
                                            <i class="fas fa-star"></i> <?= $report['rate'] ?>
                                        </span>
                                        <span class="meta-tag tag-info">
                                            <i class="fas fa-calendar"></i> <?= $report['date'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="item-content">
                                <p><?= $report['msg'] ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>لا توجد تقارير حتى الآن</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <h2 class="section-title">الوظائف المتاحة</h2>
        <div class="cards-grid">
            <div class="main-card">
                <div class="card-header">
                    <i class="fas fa-briefcase"></i>
                    <h3>فرص العمل</h3>
                </div>
                
                <div class="items-container">
                    <?php if($jobs): ?>
                        <?php foreach($jobs as $job): ?>
                        <div class="item-card">
                            <div class="item-header">
                                <div style="flex: 1;">
                                    <h4 class="item-title"><?= $job['job'] ?></h4>
                                    <div class="item-meta">
                                        <span class="meta-tag tag-info">
                                            <i class="fas fa-building"></i> <?= $job['name'] ?>
                                        </span>
                                        <span class="meta-tag tag-warning">
                                            <i class="fas fa-graduation-cap"></i> <?= $job['req'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="item-content">
                                <p><?= $job['info'] ?></p>
                            </div>
                            <div class="item-footer">
                                <span class="item-date">نشر في: <?= $job['date'] ?></span>
                                <a href="apply.php?id=<?= $job['id'] ?>" class="btn-action">
                                    <i class="fas fa-paper-plane"></i> تقديم الطلب
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-briefcase"></i>
                            <p>لا توجد وظائف متاحة حالياً</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <h2 class="section-title">طلبات التقديم</h2>
        <div class="cards-grid">
            <div class="main-card">
                <div class="card-header">
                    <i class="fas fa-clipboard-list"></i>
                    <h3>حالة الطلبات</h3>
                </div>
                
                <div class="items-container">
                    <?php if($applications): ?>
                        <?php foreach($applications as $application): ?>
                        <div class="item-card">
                            <div class="item-header">
                                <div style="flex: 1;">
                                    <h4 class="item-title"><?= $application['job_name'] ?></h4>
                                    <div class="item-meta">
                                        <span class="meta-tag tag-info">
                                            <i class="fas fa-building"></i> <?= $application['company'] ?>
                                        </span>
                                        <span class="meta-tag tag-warning">
                                            <i class="fas fa-clock"></i> قيد المراجعة
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="item-footer">
                                <span class="item-date">قدم في: <?= $application['date'] ?></span>
                                <div style="display: flex; align-items: center; gap: 0.8rem; font-weight: 500;">
                                    <i class="fas fa-user-graduate"></i>
                                    <span><?= $user_info['name'] ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-file-alt"></i>
                            <p>لا توجد طلبات تقديم حتى الآن</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <script>
        // إنشاء الأشكال العائمة في الخلفية
        document.addEventListener('DOMContentLoaded', function() {
            const shapesContainer = document.getElementById('floatingShapes');
            const shapesCount = 15;
            
            for (let i = 0; i < shapesCount; i++) {
                const shape = document.createElement('div');
                shape.classList.add('shape');
                
                const size = Math.random() * 80 + 20;
                const opacity = Math.random() * 0.3 + 0.1;
                const color = `rgba(255, 255, 255, ${opacity})`;
                
                shape.style.width = `${size}px`;
                shape.style.height = `${size}px`;
                shape.style.background = color;
                
                const posX = Math.random() * 100;
                const posY = Math.random() * 100;
                const delay = Math.random() * 10;
                const duration = Math.random() * 10 + 10;
                
                shape.style.right = `${posX}%`;
                shape.style.top = `${posY}%`;
                shape.style.animationDelay = `${delay}s`;
                shape.style.animationDuration = `${duration}s`;
                
                shapesContainer.appendChild(shape);
            }
        });
    </script>
</body>
</html>
<?php
} else {
    header("Location: login.php");
    exit();
}
?>