<?php

 require_once("token.php");
 require_once("../public/config.php");   
    // Get data form inputs
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
    if($_SERVER['REQUEST_METHOD'] == "POST" ){
        $name = filter_var($_POST['name'] , FILTER_SANITIZE_STRING);
        $grade = filter_var($_POST['grade'] ,FILTER_SANITIZE_STRING );
        $username = filter_var($_POST['username'] ,FILTER_SANITIZE_STRING );
        $rate = (int) $_POST['rate']  ;
        $email = filter_var($_POST['email'] ,FILTER_SANITIZE_EMAIL);
        $date = $_POST['date'];
        $password = filter_var($_POST['password'] , FILTER_SANITIZE_STRING);
        $form_data = [];
        $error_msg = [];
        
        // set errors messages
        // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!

        // set empty data error
        if(empty_data($name,$username, $grade , $rate , $email , $date ,$password )){
            $error_msg['empty_data'] = "الرجاء املاء جميع الحقول";
        }
         // set invalid email error
        else if(valid_email( $email )){
            $error_msg['vaild_email'] = "الرجاء اختيار ايميل صحيح";
        }
         
         // set taken email error
        else if(taken_email($pdo , $email)  ){
            $error_msg['taken_email'] = "عذرا هذا الايميل مسجل سابقا ";
        }
        // set unmatched passwords
       
        // set length of name
        else if(len_name($name)){
            $error_msg['len_name'] = "الرجاء اختيار اسمك الثلاثي ";
        }
        // set length of passwords
        else if(len_pwd($password )  ){
            $error_msg['len_pwd'] = "كلمة السر يجب ان تكون 8 او اكبر ";
        }
        // set length of passwords
        else if(len_rate($rate)){
            $error_msg['len_rate'] = "عذرا المعدل يجب ان يكون 50 فما فوق";
        }
        // set taken username error
        else if(taken_username($pdo , $username)  ){
            $error_msg['taken_username'] = "عذرا اسم المستخدم مأخوذ مسبقا ";
        }
        // set length of username
        else if(len_username($username)){
            $error_msg['len_username'] = "يجب ان يكون اسم المستخدم ثلاث حروف انجليزية او اكبر ";
        }
       
        // end error messages
        // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!

        
        // return error to the index page
        // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
        if(!empty($error_msg)){
            
            $_SESSION['signup_error1'] = $error_msg;
            header("Location: signup.php");
            exit();
        }


        // send the data to the database after been sanitized and validated
        // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
        if(empty($error_msg)){
            $query = "INSERT INTO student (name ,username, grade , avg , email , date , pwd) 
            VALUES (:name,:username , :grade, :avg , :email , :date , :pwd);";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(":name" , $name);
            $stmt->bindParam(":username" , $username);
            $stmt->bindParam(":grade" , $grade);
            $stmt->bindParam(":avg" , $rate);
            $stmt->bindParam(":email" , $email);
            $stmt->bindParam(":date" , $date);
            $pwd = password_hash($password , PASSWORD_DEFAULT);
            $stmt->bindParam(":pwd" , $pwd);
            $stmt->execute();
            header("Location: login.php");
            exit();
            $pdo = null;
            die($pdo);
            

            
        }

    }



    else{
        header("Location: ../index.php");
        exit();
        die();
    }


    // set error handlers
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!

    // function for empty data
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
    function empty_data($name,$username , $grade , $rate , $email , $date , $password ){
        if(empty($name) || empty($username) || empty($grade)|| empty($rate)|| empty($email) || empty($date) || empty($password) ){
            return true;
        }
        else{
            return false;
        }
    }

    // function for checking the vaild email
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
    function valid_email($email){
        if(!filter_var($email , FILTER_VALIDATE_EMAIL)){
            return true;
        }
        else{
            return false;
        }
    }
    
    // function for taken username
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
    function taken_username(object $pdo , $username){
        $q = "SELECT * FROM student WHERE username = :username;";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":username" , $username);
        $stmt->execute();
        $result = $stmt->fetch();
        if($result){
            return true;
        }
        else{
            return false;
        }
        exit();
        $pdo = null;
        die($pdo);
        
        
    }

    
    
    

    
    // function for taken email
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
    function taken_email(object $pdo , $email){
        $q = "SELECT * FROM student WHERE email = :email;";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":email" , $email);
        $stmt->execute();
        $result = $stmt->fetch();
        if($result){
            return true;
        }
        else{
            return false;
        }
        exit();
        $pdo = null;
        die($pdo);
        
    }

    
    
    // function for length of the name
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
    function len_name($name){
        if(strlen($name) < 12){
            return true;
        }
        else{
            return false;
        }
    }
    function len_rate($rate){
        if($rate < 50 ){
            return true;
        }
        else{
            return false;
        }
    }
    
    

    function len_pwd($password ){
        if(strlen($password) < 8 ){
            return true;
        }
        else{
            return false;
        }
    }

    // function for length of the username
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
    function len_username($username){
        if(strlen($username) < 3){
            return true;
        }
        else{
            return false;
        }
    }
    // end error functions 
    // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!