<?php
require_once("../public/config.php");
session_start();
if(isset($_SESSION['college_info']) ){
    $user_info = $_SESSION['college_info'];
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $q = "SELECT * FROM student WHERE id = :id";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":id" , $id);
        $stmt->execute();
        $result = $stmt->fetch();
        $stud_name = $result['name'];
        $stud_grade = $result['grade'];
    }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام التقويم التتبعي - كتابة التقرير</title>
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

        .btn-back {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.25);
            text-decoration: none;
            padding: 1rem 2rem;
            border-radius: 15px;
            transition: var(--transition);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        .main-container {
            padding: 3rem 4rem;
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            width: 100%;
        }

        .page-badge {
            display: inline-block;
            padding: 0.8rem 2rem;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50px;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .page-title {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #fff, #e0f2fe, #a5f3fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .page-subtitle {
            font-size: 1.4rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .form-container {
            width: 100%;
            max-width: 800px;
        }

        .form-card {
            padding: 3rem;
            background: var(--gradient-card);
            backdrop-filter: blur(25px);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: var(--card-shadow);
        }

        .form-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid rgba(255, 255, 255, 0.15);
        }

        .form-header i {
            font-size: 2.8rem;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-header h3 {
            font-size: 2.2rem;
            color: white;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: block;
            margin-bottom: 1rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 1.2rem;
        }

        .form-control {
            width: 100%;
            padding: 1.2rem 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            color: white;
            font-size: 1.1rem;
            transition: var(--transition);
            backdrop-filter: blur(5px);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.3);
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-control:read-only {
            background: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.7);
            cursor: not-allowed;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='white'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 1.5rem center;
            background-size: 1.2rem;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
            line-height: 1.6;
        }

        .student-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .info-card {
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .info-label {
            font-size: 0.9rem;
            opacity: 0.7;
            margin-bottom: 0.5rem;
        }

        .info-value {
            font-size: 1.2rem;
            font-weight: 600;
            color: white;
        }

        .rating-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .rating-option {
            position: relative;
        }

        .rating-option input {
            display: none;
        }

        .rating-label {
            display: block;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .rating-option input:checked + .rating-label {
            background: rgba(16, 185, 129, 0.3);
            border-color: rgba(16, 185, 129, 0.5);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.2);
        }

        .rating-option:nth-child(2) input:checked + .rating-label {
            background: rgba(239, 68, 68, 0.3);
            border-color: rgba(239, 68, 68, 0.5);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.2);
        }

        .form-actions {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            margin-top: 3rem;
        }

        .btn-submit {
            background: rgba(16, 185, 129, 0.25);
            color: white;
            border: 1px solid rgba(16, 185, 129, 0.35);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.15);
            flex: 1;
        }

        .btn-submit:hover {
            background: rgba(16, 185, 129, 0.35);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.25);
        }

        @media (max-width: 768px) {
            .nav {
                padding: 1.5rem;
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .main-container {
                padding: 2rem 1.5rem;
            }
            
            .page-title {
                font-size: 2.5rem;
            }
            
            .student-info {
                grid-template-columns: 1fr;
            }
            
            .rating-options {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="floating-shapes" id="floatingShapes"></div>
    
    <nav class="nav glass-effect">
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="user-details">
                <h3>مرحباً، <?= $user_info['name'] ?></h3>
                <p>مشرف نظام التقويم التتبعي</p>
            </div>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="home.php" class="btn-back">
                <i class="fas fa-arrow-right"></i> العودة للرئيسية
            </a>
            <form action="logout.php" method="post">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </button>
            </form>
        </div>
    </nav>

    <div class="main-container">
        <div class="page-header">
            <div class="page-badge">
                <i class="fas fa-clipboard-check"></i> نظام التقييم الأكاديمي
            </div>
            <h1 class="page-title">التقويم التتبعي</h1>
            <p class="page-subtitle">إعداد تقرير التقييم الشامل للخريج</p>
        </div>
        
        <div class="form-container">
            <div class="form-card">
                <div class="form-header">
                    <i class="fas fa-file-signature"></i>
                    <h3>نموذج التقرير التقييمي</h3>
                </div>
                
                <form action="report.inc.php" method="post">
                    <div class="student-info">
                        <div class="info-card">
                            <div class="info-label">اسم الخريج</div>
                            <div class="info-value"><?= $stud_name ?></div>
                        </div>
                        <div class="info-card">
                            <div class="info-label">القسم الأكاديمي</div>
                            <div class="info-value"><?= $stud_grade ?></div>
                        </div>
                    </div>
                    
                    <input type="text" name="id" value="<?= $id ?>" hidden required>
                    <input type="text" name="college_name" value="<?= $user_info['name'] ?>" hidden required>
                    
                    <div class="form-group">
                        <label class="form-label">التقييم العام</label>
                        <div class="rating-options">
                            <div class="rating-option">
                                <input type="radio" id="rate-good" name="rate" value="جيد" required>
                                <label for="rate-good" class="rating-label">
                                    <i class="fas fa-thumbs-up"></i> أداء جيد
                                </label>
                            </div>
                            <div class="rating-option">
                                <input type="radio" id="rate-poor" name="rate" value="سيء" required>
                                <label for="rate-poor" class="rating-label">
                                    <i class="fas fa-thumbs-down"></i> يحتاج تحسين
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="msg" class="form-label">التقرير التفصيلي</label>
                        <textarea 
                            id="msg" 
                            name="msg" 
                            class="form-control" 
                            placeholder="اكتب هنا التقرير التفصيلي عن أداء الخريج الأكاديمي والمهني، بما في ذلك نقاط القوة والضعف والتوصيات..." 
                            required
                        ></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <a href="home.php" class="btn btn-back" style="text-decoration: none;">
                            <i class="fas fa-arrow-right"></i> إلغاء
                        </a>
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-paper-plane"></i> إرسال التقرير
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // إنشاء الأشكال العائمة في الخلفية
        document.addEventListener('DOMContentLoaded', function() {
            const shapesContainer = document.getElementById('floatingShapes');
            const shapesCount = 12;
            
            for (let i = 0; i < shapesCount; i++) {
                const shape = document.createElement('div');
                shape.classList.add('shape');
                
                const size = Math.random() * 60 + 20;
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

        // تأثيرات تفاعلية للحقول
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-5px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>
<?php
} else {
    header("Location: login.php");
    exit();
}