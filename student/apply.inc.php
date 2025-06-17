<?php
    require_once("../public/config.php");
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $name = $_POST['name'];
        $company = $_POST['company'];
        $job_name = $_POST['job_name'];
        $grade = $_POST['grade'];
        $email = $_POST['email'];
        $stud_id = $_POST['stud_id'];

        // Insert report to the db
        $q = "INSERT INTO apply (name ,job_name , company , grade,stud_id,email ) VALUES(:name ,:job_name , :company , :grade,:stud_id,:email)";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":name" , $name);
        $stmt->bindParam(":email" , $email);
        $stmt->bindParam(":stud_id" , $stud_id);
        $stmt->bindParam(":job_name" , $job_name);
        $stmt->bindParam(":grade" , $grade);
        $stmt->bindParam(":company" , $company);
        $stmt->execute();
        if($stmt){
            header("Location: home.php");
            exit();
        }
        $stmt = null;
        die($stmt);
        
    }
    else{
        header("Location: home.php");
        exit();
    }