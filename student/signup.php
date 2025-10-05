<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - مسار</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem;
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

        .signup-container {
            width: 100%;
            max-width: 600px;
            animation: slideUp 1s ease-out;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .logo {
            width: 80px;
            height: 80px;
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
            font-size: 2.5rem;
            color: white;
        }

        .brand {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .brand h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(45deg, #fff, #e0f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .brand .tagline {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }

        .signup-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 3rem;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }

        .signup-card::before {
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

        .signup-card:hover::before {
            transform: translateX(100%);
        }

        .card-header {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
        }

        .card-header h2 {
            font-size: 2.2rem;
            color: white;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .card-header p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
        }

        .card-header::after {
            content: '';
            position: absolute;
            bottom: -15px;
            right: 50%;
            transform: translateX(50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--accent), var(--success));
            border-radius: 2px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.8rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.2rem;
        }

        .form-control {
            width: 100%;
            padding: 1.2rem 3rem 1.2rem 1.2rem;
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
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }

        .checkbox-group input {
            margin-left: 10px;
            width: 20px;
            height: 20px;
            accent-color: var(--secondary);
        }

        .checkbox-group label {
            color: rgba(255, 255, 255, 0.9);
            cursor: pointer;
            margin: 0;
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
            width: 100%;
            text-align: center;
            font-size: 1.2rem;
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
            margin-bottom: 1.5rem;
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

        .btn:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .signup-links {
            text-align: center;
            margin-top: 1.5rem;
        }

        .signup-links a {
            color: var(--accent);
            text-decoration: none;
            transition: var(--transition);
            font-weight: 600;
        }

        .signup-links a:hover {
            color: white;
            text-decoration: underline;
        }

        .error-messages {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.5);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(5px);
        }

        .error-messages span {
            display: block;
            color: #FECACA;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .error-messages span:last-child {
            margin-bottom: 0;
        }

        .form-hint {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 0.5rem;
            display: block;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .signup-card {
                padding: 2rem 1.5rem;
            }
            
            .brand h1 {
                font-size: 2rem;
            }
            
            .card-header h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="particles" id="particles"></div>
    
    <div class="signup-container">
        <div class="logo-container">
            <div class="logo">
                <i class="fas fa-rocket"></i>
            </div>
            <div class="brand">
                <h1>مسار</h1>
                <div class="tagline">نظام التتبع الوظيفي للخريجين</div>
            </div>
        </div>
        
        <div class="signup-card">
            <div class="card-header">
                <h2>انضم إلى رحلتنا!</h2>
                <p>أنشئ حسابك وابدأ رحلتك المهنية معنا</p>
            </div>
            
            <form action="signup.inc.php" method="post">
                <?php 
                    if(!empty($_SESSION['signup_error1']) ){
                        echo '<div class="error-messages">';
                        $errors = $_SESSION['signup_error1'];
                        foreach($errors as $row){
                            echo "<span><i class='fas fa-exclamation-circle'></i> $row</span>";
                        }
                        echo '</div>';
                    }
                ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">الاسم الثلاثي</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="name" name="name" class="form-control" placeholder="الاسم الثلاثي الكامل" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">اسم المستخدم</label>
                        <div class="input-with-icon">
                            <i class="fas fa-at"></i>
                            <input type="text" id="username" name="username" class="form-control" placeholder="يكتب بالإنجليزية" required>
                        </div>
                        <span class="form-hint">ثلاثة أحرف أو أكثر مثل mmm</span>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="grade">الشهادة الجامعية</label>
                        <div class="input-with-icon">
                            <i class="fas fa-graduation-cap"></i>
                            <input type="text" id="grade" name="grade" class="form-control" placeholder="التخصص الجامعي" required>
                        </div>
                        <span class="form-hint">مثل: علوم حاسوب</span>
                    </div>
                    
                    <div class="form-group">
                        <label for="rate">المعدل الدراسي</label>
                        <div class="input-with-icon">
                            <i class="fas fa-chart-line"></i>
                            <input type="text" id="rate" name="rate" class="form-control" placeholder="المعدل التراكمي" maxlength="2" required>
                        </div>
                        <span class="form-hint">رقم صحيح مثل 99</span>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="text" id="email" name="email" class="form-control" placeholder="البريد الإلكتروني الشخصي" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">تاريخ الميلاد</label>
                        <div class="input-with-icon">
                            <i class="fas fa-calendar"></i>
                            <input type="date" id="date" name="date" class="form-control" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="كلمة المرور" required>
                    </div>
                    <span class="form-hint">ثمانية أحرف أو أكثر</span>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="showPasswordCheckbox" onclick="togglePassword()">
                    <label for="showPasswordCheckbox">إظهار كلمة المرور</label>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> إنشاء الحساب
                </button>
            </form>
            
            <div class="signup-links">
                <a href="login.php">لديك حساب بالفعل؟ سجل الدخول</a>
            </div>
        </div>
    </div>

    <script>
        // Function to toggle password visibility based on checkbox status
        function togglePassword() {
            let passwordInput = document.getElementById('password');
            let checkbox = document.getElementById('showPasswordCheckbox');
            
            // If checkbox is checked, show password; otherwise, hide it
            if (checkbox.checked) {
                passwordInput.type = "text"; // Show the password
            } else {
                passwordInput.type = "password"; // Hide the password
            }
        }

        // إنشاء الجسيمات المتحركة في الخلفية
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 20;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // أحجام وألوان عشوائية
                const size = Math.random() * 40 + 10;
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