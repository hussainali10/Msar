<?php
require_once("../public/config.php");
session_start();
if(isset($_SESSION['work_info']) ){
    $user_info = $_SESSION['work_info'];
    
    // جلب عدد الوظائف المنشورة
    $q_jobs = "SELECT COUNT(*) as total FROM jobs WHERE name = :name AND work_id = :id";
    $stmt_jobs = $pdo->prepare($q_jobs);
    $stmt_jobs->bindParam(":name", $user_info['name']);
    $stmt_jobs->bindParam(":id", $user_info['Id']);
    $stmt_jobs->execute();
    $total_jobs = $stmt_jobs->fetch()['total'];
    
    // جلب عدد المتقدمين
    $q_applicants = "SELECT COUNT(*) as total FROM `apply` WHERE company = :name";
    $stmt_applicants = $pdo->prepare($q_applicants);
    $stmt_applicants->bindParam(":name", $user_info['name']);
    $stmt_applicants->execute();
    $total_applicants = $stmt_applicants->fetch()['total'];
    
    // جلب الوظائف المنشورة
    $q_jobs_list = "SELECT * FROM jobs WHERE name = :name AND work_id = :id";
    $stmt_jobs_list = $pdo->prepare($q_jobs_list);
    $stmt_jobs_list->bindParam(":name", $user_info['name']);
    $stmt_jobs_list->bindParam(":id", $user_info['Id']);
    $stmt_jobs_list->execute();
    $jobs = $stmt_jobs_list->fetchAll();
    
    // جلب المتقدمين
    $q_applicants_list = "SELECT * FROM `apply` WHERE company = :name";
    $stmt_applicants_list = $pdo->prepare($q_applicants_list);
    $stmt_applicants_list->bindParam(":name", $user_info['name']);
    $stmt_applicants_list->execute();
    $applicants = $stmt_applicants_list->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام التقويم التتبعي - <?= $user_info['name'] ?></title>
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

        .btn-primary {
            background: rgba(139, 92, 246, 0.25);
            color: white;
            border: 1px solid rgba(139, 92, 246, 0.35);
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.15);
        }

        .btn-primary:hover {
            background: rgba(139, 92, 246, 0.35);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(139, 92, 246, 0.25);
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
            grid-template-columns: repeat(3, 1fr);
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

        .tag-primary {
            background: rgba(139, 92, 246, 0.25);
            color: #DDD6FE;
            border: 1px solid rgba(139, 92, 246, 0.35);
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

        .job-text {
            max-width: 400px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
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
                grid-template-columns: 1fr;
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
                <i class="fas fa-building"></i>
            </div>
            <div class="user-details">
                <h3>مرحباً، <?= $user_info['name'] ?></h3>
                <p>مدير نظام التوظيف</p>
            </div>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="job.inc.php?id=<?= $user_info['Id'] ?>" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> نشر وظيفة جديدة
            </a>
            <form action="logout.php" method="post">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </button>
            </form>
        </div>
    </nav>

    <section class="hero-section">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-briefcase"></i> نظام التوظيف والتقييم المهني
            </div>
            <h1 class="hero-title">التقويم التتبعي</h1>
            <h2 class="hero-subtitle">لوحة تحكم جهة العمل</h2>
            <p class="hero-description">
                نظام متكامل لإدارة التوظيف وتقييم المهارات المهنية للخريجين. يمكنك من خلال هذه المنصة 
                نشر الوظائف الشاغرة، متابعة طلبات التوظيف، وتقييم المهارات المهنية للمتقدمين.
            </p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-number"><?= $total_jobs ?></div>
                    <div class="stat-label">الوظائف المنشورة</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?= $total_applicants ?></div>
                    <div class="stat-label">المتقدمين للوظائف</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-number"><?= $user_info['name'] ?></div>
                    <div class="stat-label">جهة العمل</div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section">
        <h2 class="section-title">الوظائف المنشورة</h2>
        <div class="cards-grid">
            <div class="main-card">
                <div class="card-header">
                    <i class="fas fa-tasks"></i>
                    <h3>إعلانات الوظائف الشاغرة</h3>
                </div>
                
                <div class="items-container">
                    <?php if($jobs): ?>
                        <?php foreach($jobs as $job): ?>
                        <div class="item-card">
                            <div class="item-header">
                                <div style="flex: 1;">
                                    <h4 class="item-title"><?= $job['job'] ?></h4>
                                    <div class="item-meta">
                                        <span class="meta-tag tag-primary">
                                            <i class="fas fa-building"></i> <?= $job['name'] ?>
                                        </span>
                                        <span class="meta-tag tag-warning">
                                            <i class="fas fa-graduation-cap"></i> <?= $job['req'] ?>
                                        </span>
                                        <span class="meta-tag tag-info">
                                            <i class="fas fa-calendar-alt"></i> <?= $job['date'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="item-content">
                                <p class="job-text"><?= $job['info'] ?></p>
                            </div>
                            <div class="item-footer">
                                <span class="item-date">تاريخ النشر: <?= $job['date'] ?></span>
                                <a href="delete.php?id=<?= $job['id'] ?>" class="btn-action" style="background: rgba(239, 68, 68, 0.25);">
                                    <i class="fas fa-trash-alt"></i> حذف الوظيفة
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-briefcase"></i>
                            <p>لا توجد وظائف منشورة حالياً</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <h2 class="section-title">المتقدمين للوظائف</h2>
        <div class="cards-grid">
            <div class="main-card">
                <div class="card-header">
                    <i class="fas fa-user-tie"></i>
                    <h3>طلبات التوظيف المقدمة</h3>
                </div>
                
                <div class="items-container">
                    <?php if($applicants): ?>
                        <?php foreach($applicants as $applicant): ?>
                        <div class="item-card">
                            <div class="item-header">
                                <div style="flex: 1;">
                                    <h4 class="item-title"><?= $applicant['name'] ?></h4>
                                    <div class="item-meta">
                                        <span class="meta-tag tag-success">
                                            <i class="fas fa-briefcase"></i> <?= $applicant['job_name'] ?>
                                        </span>
                                        <span class="meta-tag tag-warning">
                                            <i class="fas fa-graduation-cap"></i> <?= $applicant['grade'] ?>
                                        </span>
                                        <span class="meta-tag tag-info">
                                            <i class="fas fa-calendar-alt"></i> <?= $applicant['date'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="item-content">
                                <p>معلومات الاتصال: <?= $applicant['email'] ?></p>
                            </div>
                            <div class="item-footer">
                                <span class="item-date">تاريخ التقديم: <?= $applicant['date'] ?></span>
                                <span class="btn-action">
                                    <i class="fas fa-envelope"></i> التواصل
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-user-tie"></i>
                            <p>لا توجد طلبات توظيف مرفوعة حتى الآن</p>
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