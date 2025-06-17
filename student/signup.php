<!-- Signup Page -->
<?php 
    require_once("token.php");
     require_once("../public/config.php");
    

   
   


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>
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
</script>
    <style>
        /* Simple styling for form */
        body {
            font-family: Arial, sans-serif;
            margin: 0px;
            padding: 0px;
            direction: rtl;
           font-weight: bold;
        }
        form {
            min-width: 400px;
            margin: 0 auto;
            padding: 10px 50px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 5px 5px 5px #009879;
            
            
        }
        input[type="text"], input[type="password"] , input[type="date"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
           
        }
        input:focus{
            outline: #009879 2px solid;
        }
        input[type="checkbox"] {
            margin-right: 10px;
        }
        input[type="submit"] {
            background-color: #009879;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: .3s linear;
        }
        input[type="submit"]:hover {
            box-shadow: 3px 3px 3px #009879;
        }
        div{
            display: flex;
            justify-content: center;
            align-items: center;
            
        }
       
    </style>

</head>
<body>

    <div>
    <h2 style="margin:5px 0px 0px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;">انشاء الحساب - للخريجين</h2>
    </div>
    <div style=" padding:10px;">
    <form action="signup.inc.php" method="post">
            <?php 
                
                if(!empty($_SESSION['signup_error1']) ){
                    $errors = $_SESSION['signup_error1'];
                    foreach($errors as $row){
                        echo "<span style='color:red; margin:10px 0px;'>* $row</span>";
                    }
                    
                }
                
                
            ?>
                <!-- name Input -->
                <label for="name" style="display: block; margin:10px 0px 0px 0px;">الاسم الثلاثي </label>
                <input type="text"  name="name" placeholder="الاسم الثلاثي الكامل" ><br>
                <!-- name Input -->
                <label for="name">اسم المستخدم</label>
                <input type="text"  name="username" placeholder=" يكتب بالانجليزي ويكون ثلاث حروف او اكبر مثل mmm" ><br>
                <!-- Username Input -->
                <label for="username">الشهادة الجامعية</label>
                <input type="text"  name="grade" placeholder="تكتب التخصص فقط مثل علوم حاسوب" ><br>
                <!-- Username Input -->
                <label for="username">المعدل الدراسي</label>
                <input type="text" maxlength="2"  name="rate" placeholder="يكتب المعدل رقم صحيح فقط مثل 99" ><br>
                <!-- email Input -->
                <label for="email">الايميل</label>
                <input type="text" id="username" name="email" placeholder="الايميل الشخصي" ><br>
                <!-- date Input -->
                <label for="username">تاريخ التولد</label>
                <input type="date"  name="date" ><br>
                <!-- password Input -->
                <label for="username">الرمز السري</label>
                <input type="password" class="password" id="password" name="password"  placeholder="يكتب الرمز السري ثمان حروف او اكثر" ><br>
                <!-- Show Password Checkbox -->
                <label for="showPasswordCheckbox">
                    <input type="checkbox" id="showPasswordCheckbox" onclick="togglePassword()"> اضهار الرمز
                </label><br><br>
                <!-- Submit Button -->
                <input type="submit" value="انشاء الحساب">
        
        
    </form>
    </div>
</body>

</html>
