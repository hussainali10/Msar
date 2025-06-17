<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقويم التتبعي</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            direction: rtl;
            font-weight: bold;
        }
        
        .main{
            display: flex;
            justify-content:space-around;
            align-items: center;
            height: 100vh;
            padding: 10px;
            /* position: relative; */
        }

        .card{
            background-color: white;
            border: 1px solid #ccc;
            padding: 20px;
            color: black;
            border-radius: 2px;
            box-shadow: 5px 5px 5px #009879;
            margin: 22px;
            transition: all .3s linear;
            
        }
        .card p{
            margin: 10px;
            width: 400px;
            
        }
        .card h3{
            background-color:#009879;
            text-align: center;
            padding: 5px;
            color: white;
            margin: 10px;
        }

        .card a{
            text-decoration: none;
            color: white;
            background-color: #009879;
            padding: 5px ;
            margin: 10px;
            border-radius: 2px;
            transition: .3s linear;
        }
        .card a:hover{
            box-shadow: 3px 3px 1px #dc3545;
        }
        .main img{
            /* position: absolute; */
            width: 100%;
            height: 100%;
            
        }
    </style>
</head>
<body>
    <section class="main">
        <div>
            <h1 style="text-align: center; background-color:#009879; padding:10px; color:white; font-size:30px;">مرحبا بكم في نظام التقويم التتبعي</h1>
            <div class="card" >
                <h3>اذا كنت خريج</h3>
                <p>اذا كنت من الخريجين وتبحث عن فرص عمل يمكنك تسجيل الدخول او انشاء حساب من خلال الازرار
                    واستخدام الوظائف المخصصة لك.
                </p>
                <div>
                    <a href="student/login.php">تسجيل الدخول</a>
                    <a href="student/signup.php">انشاء حساب</a>
                </div>
            </div>
            <div class="card">
                <h3>اذا كنت مشرف جامعة</h3>
                <p>
                      اذا كنت من مشرفين الجامعة وتريد تقييم اداء الخريجين  يمكنك تسجيل الدخول او انشاء حساب من خلال الازرار
                      الاتية واستخدام الوظائف المخصصة لك.
                </p>
                <div>
                    <a href="college/login.php">تسجيل الدخول</a>
                    <a href="college/signup.php">انشاء حساب</a>
                </div>
            </div>
            <div class="card" >
                <h3>اذا كنت من جهات التوظيف</h3>
                <p>اذا كنت من جهات التوظيف وتبحث عن موظفين ذو مهارات عالية يمكنك تسجيل الدخول او انشاء حساب من خلال 
                    الازرار الاتية ثم استخدام الوظائف المخصصة لك.
                    
                </p>
                <div>
                    <a href="work/login.php">تسجيل الدخول</a>
                    <a href="work/signup.php">انشاء حساب</a>
                </div>
            </div>
        </div>
        <img src="public/pic6.png" alt="">
    </section>
    
</body>
</html>