<?php
require_once("../public/config.php");
session_start();

if(isset($_SESSION['work_info'])) {
    $user_info = $_SESSION['work_info'];
    $work_id = $_GET['id'] ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نشر وظيفة جديدة - <?= $user_info['name'] ?></title>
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
            padding: 2rem;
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

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            background: var(--gradient-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .user-details h3 {
            font-size: 1.4rem;
            margin-bottom: 0.3rem;
            font-weight: 700;
        }

        .user-details p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            padding: 1rem 2rem;
            border-radius: 18px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 1rem;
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

        .btn-success {
            background: rgba(16, 185, 129, 0.25);
            color: white;
            border: 1px solid rgba(16, 185, 129, 0.35);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.15);
        }

        .btn-success:hover {
            background: rgba(16, 185, 129, 0.35);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.25);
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

        .form-card {
            padding: 3rem;
            background: var(--gradient-card);
            backdrop-filter: blur(25px);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: var(--card-shadow);
        }

        .form-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .form-header i {
            font-size: 4rem;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
        }

        .form-header h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #fff, #e0f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .form-header p {
            font-size: 1.2rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: block;
            font-size: 1.2rem;
            margin-bottom: 0.8rem;
            font-weight: 600;
            opacity: 0.9;
        }

        .form-input, .form-textarea, .form-select {
            width: 100%;
            padding: 1.2rem 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            color: white;
            font-size: 1.1rem;
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }

        .form-input:focus, .form-textarea:focus, .form-select:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-input::placeholder, .form-textarea::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-input:read-only {
            background: rgba(255, 255, 255, 0.05);
            opacity: 0.7;
            cursor: not-allowed;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 3rem;
        }
        .form-select option{
            background-color: #1E293B;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .nav {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
            }
            
            .form-card {
                padding: 2rem 1.5rem;
            }
            
            .form-header h1 {
                font-size: 2rem;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="floating-shapes" id="floatingShapes"></div>
    
    <div class="container">
        <nav class="nav glass-effect">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-building"></i>
                </div>
                <div class="user-details">
                    <h3><?= $user_info['name'] ?></h3>
                    <p>نشر وظيفة جديدة</p>
                </div>
            </div>
            <a href="home.php" class="btn btn-danger">
                <i class="fas fa-arrow-right"></i> العودة للرئيسية
            </a>
        </nav>

        <div class="form-card">
            <div class="form-header">
                <i class="fas fa-briefcase"></i>
                <h1>نشر وظيفة جديدة</h1>
                <p>املأ النموذج أدناه لنشر وظيفة شاغرة جديدة في شركتك وجذب أفضل المواهب</p>
            </div>

            <form method="POST" action="job.php">
                <input type="hidden" name="work_id" value="<?= $work_id ?>">
                
                <div class="form-group">
                    <label class="form-label" for="name">
                        <i class="fas fa-building"></i> اسم الشركة
                    </label>
                    <input type="text" class="form-input" id="name" name="name" 
                           value="<?= $user_info['name'] ?>" readonly required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="job">
                        <i class="fas fa-tag"></i> عنوان الوظيفة
                    </label>
                    <input type="text" class="form-input" id="job" name="job" 
                           placeholder="مثال: مبرمج ويب، مصمم جرافيك، مدخل بيانات..." 
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="req">
                        <i class="fas fa-graduation-cap"></i> المؤهلات المطلوبة
                    </label>
                    <select class="form-select" id="req" name="req" required>
                        <option value="">اختر التخصص المطلوب</option>
                        <option value="علوم حاسب">علوم حاسب</option>
                        <option value="هندسة برمجيات">هندسة برمجيات</option>
                        <option value="تقنية المعلومات">تقنية المعلومات</option>
                        <option value="هندسة كهربائية">هندسة كهربائية</option>
                        <option value="هندسة ميكانيكية">هندسة ميكانيكية</option>
                        <option value="إدارة أعمال">إدارة أعمال</option>
                        <option value="محاسبة">محاسبة</option>
                        <option value="تسويق">تسويق</option>
                        <option value="أخرى">أخرى</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="info">
                        <i class="fas fa-file-alt"></i> وصف الوظيفة والمهام
                    </label>
                    <textarea class="form-textarea" id="info" name="info" 
                              placeholder="صف الوظيفة بالتفصيل، المهام المطلوبة، المهارات المطلوبة، بيئة العمل، المزايا المقدمة..." 
                              required></textarea>
                </div>

                <div class="form-actions">
                    <a href="home.php" class="btn btn-danger">
                        <i class="fas fa-times"></i> إلغاء
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane"></i> نشر الوظيفة
                    </button>
                </div>
            </form>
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

        // إضافة تأثيرات للعناصر عند التركيز
        const inputs = document.querySelectorAll('.form-input, .form-textarea, .form-select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-5px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // التحقق من النموذج قبل الإرسال
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const job = document.getElementById('job').value.trim();
            const req = document.getElementById('req').value;
            const info = document.getElementById('info').value.trim();
            
            if (!job || !req || !info) {
                e.preventDefault();
                alert('يرجى ملء جميع الحقول المطلوبة');
                return false;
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