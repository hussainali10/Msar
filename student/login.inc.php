<?php
    
    
    require_once("token.php");
    require_once("../public/config.php");
    session_start();
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = filter_var($_POST['username'] , FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'] , FILTER_SANITIZE_STRING);
        $error_msg = [];
        $user_info = [];
        // set error messages
        // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
        if(empty_data( $username  ,$password )){
            $error_msg['empty_data'] = "الرجاء املاء جميع الحقول";
        }

        // set email or username error
        // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
        else if(!invalid_input( $pdo,$username  )){
            $error_msg['invalid_data'] = "الايميل او اسم المستخدم غير صحيح";
        }
        // set password error
        // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
        else if(!check_pwd( $pdo,$password,$username  )){
            $error_msg['check_pwd'] = "كلمة السر غير صحيحة";
        }


        // send errors to the user
        if(!empty($error_msg)){
            $_SESSION['login_error1'] = $error_msg;
            header("Location: login.php");
            exit();
        }

        // send the user to homepage after finsih login
        // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
        if(empty($error_msg)){
            $q = "SELECT * FROM student WHERE username = :username OR email = :email ;";
            $stmt = $pdo->prepare($q);
            $stmt->bindParam(":username" , $username);
            $stmt->bindParam(":email" , $username);
            $stmt->execute();
            $result = $stmt->fetch();
            if($result){                
                $id = $result['id'];
                $token = bin2hex(random_bytes(16));
                setcookie('remember_me', $token, time() + (86400 * 30), "/"); // 30 days
                $q2 = "UPDATE student SET token = :token WHERE id = :id;";
                $stmt2 = $pdo->prepare($q2);
                $stmt2->bindParam(":token" , $token);
                $stmt2->bindParam(":id" , $id);
                $stmt2->execute();
                if($stmt2){
                    header("Location: home.php");
                }
                exit();
                die($pdo);
                $pdo = null;
            }
        }}
    else{
        header("Location: ../index.php");
        exit();
    }


    // set functions for error messages
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!

    // Function for empty data
    // !!!!!!!!!!!!!!!!!!!!!!!!!!
    function empty_data($username , $password ){
        if(empty($username) ||  empty($password) ){
            return true;
        }
        else{
            return false;
        }
    }

    // function for unknwon emails or username
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!
    function invalid_input($pdo,$username){
        $q = "SELECT * FROM student WHERE username = :username OR email = :email ;";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":email" , $username);
        $stmt->bindParam(":username" , $username);
        $stmt->execute();
        $result = $stmt->fetch();
        if($result){
            return true;
        }
        else{
            return false;
        }
        $pdo = null;
        die($pdo);
        exit();
    }

    // function for checking password
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!1
    function check_pwd($pdo , $password , $username){
        $q = "SELECT * FROM student WHERE username = :username OR email = :email ;";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":email" , $username);
        $stmt->bindParam(":username" , $username);
        $stmt->execute();
        $result = $stmt->fetch();
        $hashed_pwd = $result['pwd'];
        if(password_verify($password , $hashed_pwd)){
            return true;
        }
        else{
            return false;
        }
        
        $pdo = null;
        die($pdo);
        exit();
    }
    