<?php
    require_once("../public/config.php");
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $name = $_POST['name'];
        $msg = filter_var($_POST['msg'] , FILTER_SANITIZE_STRING);
        $rate = $_POST['rate'];
        $stud_id = $_POST['id'];
        $college_name = $_POST['college_name'];

        // Insert report to the db
        $q = "INSERT INTO report (name ,college_name , rate , msg , stud_id ) VALUES(:name , :name2 , :rate , :msg , :id)";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":name" , $name);
        $stmt->bindParam(":name2" , $college_name);
        $stmt->bindParam(":rate" , $rate);
        $stmt->bindParam(":msg" , $msg);
        $stmt->bindParam(":id" , $stud_id);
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