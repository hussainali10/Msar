<?php
session_start();
 require_once("../public/config.php"); 


if(isset($_COOKIE['remember_me3'])){
    $token = $_COOKIE['remember_me3'];
    $query = "SELECT * FROM work WHERE token = :token;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":token" , $token);
    $stmt->execute();
    $result = $stmt->fetch();
    if($result){
        $user_info = [
            "Id" => $result['id'],
            "name" => $result['name'],
            "username"=> $result['username'],
            "email" => $result['email'],
        ];
        $_SESSION['work_info'] = $user_info;
        header("Location: home.php");
        exit();
    }
    exit();
    die($stmt);
    $pdo = null;

}
// session_unset();
// session_destroy();