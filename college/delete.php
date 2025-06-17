<?php
    require_once("../public/config.php");
    if(isset($_GET['id'])){
        $q = "DELETE  FROM report WHERE id = :id";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":id" , $_GET['id']);
        $stmt->execute();
        header("Location: home.php");
        exit();
        $stmt = null;
        die($stmt);
    }
    else{
        header("Location: home.php");
        exit();
    }