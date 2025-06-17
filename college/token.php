<?php
session_start();
 require_once("../public/config.php"); 


if(isset($_COOKIE['remember_me2'])){
    $token = $_COOKIE['remember_me2'];
    $query = "SELECT * FROM college WHERE token = :token;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":token" , $token);
    $stmt->execute();
    $result = $stmt->fetch();
    if($result){
        $user_info = [
            "Id" => $result['id'],
            "name" => $result['name'],
            "username"=> $result['username'],
            "college" => $result['college'],
        ];
        $_SESSION['college_info'] = $user_info;
        header("Location: home.php");
        exit();
    }
    exit();
    die($stmt);
    $pdo = null;

}
// session_unset();
// session_destroy();