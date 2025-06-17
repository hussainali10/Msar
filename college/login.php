<!-- Signup Page -->
<?php 
    
    require_once("token.php");
    // session_start();
   
   
   


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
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
            max-width: 400px;
            margin: 0 auto;
            padding: 10px 40px;
            border: 1px solid #ccc;
            border-radius: 5px;
            
            box-shadow: 5px 5px 5px #009879;
        }
        input[type="text"], input[type="password"] , input[type="date"] {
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
            transition: all .3s linear;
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
    <h2 style="margin: 10px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;">تسجيل الدخول - مشرف الجامعة</h2>
    </div>
    
         <form action="login.inc.php" method="post">
         <?php 
            
            if(!empty($_SESSION['login_error2']) ){
                $errors = $_SESSION['login_error2'];
                foreach($errors as $row){
                    echo "<span style='color:red; margin:10px 0px;'>* $row</span>";
                }
                
            }
            
           
        ?>
            <!-- Username Input -->
            <label for="username" style="margin: 10px 0px 0px 0px; display:block;">  الايميل او اسم المستخدم</label>
            <input type="text"  name="username" ><br>

            <!-- password Input -->
            <label for="username">كلمة السر</label>
            <input type="password" class="password" id="password" name="password" ><br>
            <!-- Show Password Checkbox -->
            <label for="showPasswordCheckbox">
                <input type="checkbox" id="showPasswordCheckbox" onclick="togglePassword()"> اظهار كلمة السر
            </label><br><br>
            <!-- Submit Button -->
            <input type="submit" value="تسجيل الدخول">

           

        </form>
        
   
    
    

</body>

</html>
