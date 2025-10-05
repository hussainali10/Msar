<?php
require_once("../public/config.php");
session_start();
if(isset($_SESSION['student_info']) ){
    $user_info = $_SESSION['student_info'];
    if($_GET['id']){
        $work_id = $_GET['id'];
        $q = "SELECT * FROM jobs WHERE id = :id";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":id" , $work_id);
        $stmt->execute();
        $result = $stmt->fetch();
        $job_name = $result['job'];
        $job_pub = $result['name'];
        
        // التحقق من التقديم المسبق
        $q2 = "SELECT * FROM `apply` WHERE job_name = :jb AND company = :co AND stud_id = :stud_id";
        $stmt2 = $pdo->prepare($q2);
        $stmt2->bindParam(":jb" , $job_name);
        $stmt2->bindParam(":co" , $job_pub);
        $stmt2->bindParam(":stud_id" , $user_info['Id']);
        $stmt2->execute();
        $existing_application = $stmt2->fetch();
    }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقديم على الوظيفة - مسار</title>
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
            --gradient-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-card: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0.05) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent), var(--secondary));
            --card-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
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

        .apply-container {
            padding: 3rem 4rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .apply-card {
            padding: 3.5rem;
            background: var(--gradient-card);
            backdrop-filter: blur(25px);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }

        .apply-card::before {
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

        .apply-card:hover::before {
            transform: translateX(100%);
        }

        .card-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .card-icon {
            width: 100px;
            height: 100px;
            background: var(--gradient-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 2rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .card-header h1 {
            font-size: 2.8rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #fff, #e0f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .card-header p {
            font-size: 1.4rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .job-highlight {
            background: rgba(255, 255, 255, 0.1);
            padding: 1.5rem 2rem;
            border-radius: 20px;
            margin-bottom: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.15);
            text-align: center;
        }

        .job-highlight h3 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            color: white;
        }

        .job-highlight .company {
            font-size: 1.3rem;
            opacity: 0.9;
            color: var(--accent);
            font-weight: 600;
        }

        .form-grid {
            display: grid;
            gap: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .form-label {
            font-size: 1.3rem;
            font-weight: 600;
            color: white;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .form-label i {
            color: var(--accent);
            font-size: 1.2rem;
        }

        .form-input {
            padding: 1.5rem 2rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            color: white;
            font-size: 1.2rem;
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.3);
            background: rgba(255, 255, 255, 0.15);
        }

        .form-input:read-only {
            background: rgba(255, 255, 255, 0.08);
            opacity: 0.8;
            cursor: not-allowed;
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .btn-submit {
            width: 100%;
            padding: 1.5rem 2rem;
            background: var(--gradient-accent);
            color: white;
            border: none;
            border-radius: 18px;
            font-size: 1.4rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 1rem;
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3);
        }

        .btn-submit:hover:not(:disabled) {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(245, 158, 11, 0.4);
        }

        .btn-submit:disabled {
            background: rgba(255, 255, 255, 0.2);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .application-status {
            text-align: center;
            padding: 2rem;
            background: rgba(16, 185, 129, 0.15);
            border-radius: 20px;
            border: 1px solid rgba(16, 185, 129, 0.3);
            margin-top: 2rem;
        }

        .status-icon {
            font-size: 3rem;
            color: var(--success);
            margin-bottom: 1rem;
        }

        .status-message {
            font-size: 1.4rem;
            font-weight: 600;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1rem 2rem;
            color: white;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: 600;
            margin-top: 2rem;
            transition: var(--transition);
            opacity: 0.9;
        }

        .back-link:hover {
            opacity: 1;
            transform: translateX(-5px);
        }

        @media (max-width: 768px) {
            .nav {
                padding: 1.5rem;
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .apply-container {
                padding: 2rem 1.5rem;
            }
            
            .apply-card {
                padding: 2.5rem 2rem;
            }
            
            .card-header h1 {
                font-size: 2.2rem;
            }
            
            .card-icon {
                width: 80px;
                height: 80px;
                font-size: 2.5rem;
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

    <section class="apply-container">
        <div class="apply-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <h1>التقديم على الوظيفة</h1>
                <p>املأ بياناتك للتقديم على الوظيفة المناسبة</p>
            </div>

            <div class="job-highlight">
                <h3><?= $job_name ?></h3>
                <p class="company"><?= $job_pub ?></p>
            </div>

            <form action="apply.inc.php" method="post">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            اسم المتقدم
                        </label>
                        <input type="text" class="form-input" name="name" value="<?= $user_info['name'] ?>" readonly required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            البريد الإلكتروني
                        </label>
                        <input type="text" class="form-input" name="email" value="<?= $user_info['email'] ?>" readonly required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building"></i>
                            اسم الشركة
                        </label>
                        <input type="text" class="form-input" name="company" value="<?= $job_pub ?>" readonly required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-briefcase"></i>
                            اسم الوظيفة
                        </label>
                        <input type="text" class="form-input" name="job_name" value="<?= $job_name ?>" readonly required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-graduation-cap"></i>
                            الاختصاص الدراسي
                        </label>
                        <input type="text" class="form-input" name="grade" value="<?= $user_info['grade'] ?>" readonly required>
                    </div>

                    <input type="hidden" name="stud_id" value="<?= $user_info['Id'] ?>">

                    <?php if($existing_application): ?>
                        <div class="application-status">
                            <div class="status-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <p class="status-message">تم التقديم على هذه الوظيفة مسبقاً</p>
                            <button type="button" class="btn-submit" disabled>
                                <i class="fas fa-check"></i> تم التقديم مسبقاً
                            </button>
                        </div>
                    <?php else: ?>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> تأكيد التقديم
                        </button>
                    <?php endif; ?>
                </div>
            </form>

            <a href="home.php" class="back-link">
                <i class="fas fa-arrow-right"></i>
                العودة إلى الصفحة الرئيسية
            </a>
        </div>
    </section>

    <script>
        // إنشاء الأشكال العائمة في الخلفية
        document.addEventListener('DOMContentLoaded', function() {
            const shapesContainer = document.getElementById('floatingShapes');
            const shapesCount = 12;
            
            for (let i = 0; i < shapesCount; i++) {
                const shape = document.createElement('div');
                shape.classList.add('shape');
                
                const size = Math.random() * 60 + 20;
                const opacity = Math.random() * 0.2 + 0.1;
                const color = `rgba(255, 255, 255, ${opacity})`;
                
                shape.style.width = `${size}px`;
                shape.style.height = `${size}px`;
                shape.style.background = color;
                
                const posX = Math.random() * 100;
                const posY = Math.random() * 100;
                const delay = Math.random() * 10;
                const duration = Math.random() * 8 + 8;
                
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