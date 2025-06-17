<?php
    require_once("../public/config.php");
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $name = $_POST['name'];
        $job = filter_var($_POST['job'] , FILTER_SANITIZE_STRING);
        $info = filter_var($_POST['info'] , FILTER_SANITIZE_STRING);
        $req = filter_var($_POST['req'] , FILTER_SANITIZE_STRING);
        $work_id = $_POST['work_id'];

        // Insert report to the db
        $q = "INSERT INTO jobs (name ,job , req , info,work_id ) VALUES(:name , :job , :req , :info,:work_id)";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":name" , $name);
        $stmt->bindParam(":work_id" , $work_id);
        $stmt->bindParam(":job" , $job);
        $stmt->bindParam(":req" , $req);
        $stmt->bindParam(":info" , $info);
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