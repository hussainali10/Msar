<?php
session_start();
 require_once("../public/config.php"); 


if(isset($_COOKIE['remember_me'])){
    $token = $_COOKIE['remember_me'];
    $query = "SELECT * FROM student WHERE token = :token;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":token" , $token);
    $stmt->execute();
    $result = $stmt->fetch();
    if($result){
        $user_info = [
            "Id" => $result['id'],
            "name" => $result['name'],
            "username"=> $result['username'],
            "date" => $result['date'],
            "email" => $result['email'],
            "grade" => $result['grade'],
            "avg" => $result['avg'],
        ];
        $_SESSION['student_info'] = $user_info;
        header("Location: home.php");
        exit();
    }
    exit();
    die($stmt);
    $pdo = null;

}
