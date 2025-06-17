<?php

require_once("../public/config.php");
session_start();
 if(isset($_SESSION['student_info']) ){
 $user_info = $_SESSION['student_info'];
    if($_GET['id']){
        $work_id = $_GET['id'];
        $q = "SELECT * FROM jobs WHERE id = :id";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":id" , $work_id);
        $stmt->execute();
        $result = $stmt->fetch();
        $job_name = $result['job'];
        $job_pub = $result['name'];
        
    }
    ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= $user_info['username'] ?></title>
            <style>
                *{
                    padding:0;
                    margin: 0;
                    box-sizing: border-box;
                    direction: rtl;
                }
                .nav{
                    display: flex;
                    justify-content: space-around;
                    align-items: center;
                    background-color: #009879;
                    padding: 5px;
                    color: white;
                    
                }
                
                button{
                    padding: 8px 12px;
                    background-color: #dc3545;
                    margin: 5px;
                    color: white;
                    cursor: pointer;
                    border-radius: 1px;
                    transition: all .4s linear;
                    border: none;
                }
                button:hover{
                    
                    box-shadow: 3px 3px 1px white;
                }
               
                 
                .info{
                    display: flex;
                    
                    align-items: center;
                    flex-direction: column;
                }
                .form{
                    padding: 2%;
                }
                .form form{
                    min-width: 400px;
                    
                    padding: 10px 40px;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                    /* background-color: #f9f9f9; */
                    box-shadow: 5px 5px 5px #009879;
                }
                .form form input{
                    width: 100%;
                    padding: 10px;
                    margin: 10px 0;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                }
                .form form textarea{
                    width: 100%;
                    padding: 10px;
                    height: 100px;
                    margin: 10px 0;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                }
                .btn a{
                    margin: 5px 10px;
                    padding: 6.5px 14px;
                    background-color: #000324;
                    color: white;
                    text-decoration: none;
                    border-radius: 1px;
                    transition:all .4s linear;
                    border-radius: 1px;
                }
                .btn a:hover{
                    box-shadow: 0px 0px 5px black;
                }
                .btn{
                    display: flex;
                    justify-content: center;
                    align-items: center;
                }
                 
            </style>
            
        </head>
        <body>
            <div class=".container">
                <div class="nav">
                    <h3>  اسم المستخدم : <?= $user_info['username'] ?> </h3>
                   <div class="btn">
                   
                   <form action="logout.php" method="post">
                        <button type="submit">تسجيل الخروج</button>
                    </form>
                   
                   </div>
                    
                </div>
               



                <div class="info" >
                    <section class="form">
                        <h3 style="margin: 10px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;">التقديم على وظيفة <?= $job_name ?></h3>
                        <form action="apply.inc.php" method="post">
                            <span>اسم المتقدم</span>
                            <input type="text"  name="name"  value="<?= $user_info['name'] ?>" readonly  required> <br>
                            <span>الايميل الشخصي</span>
                            <input type="text"  name="email"  value="<?= $user_info['email'] ?>" readonly  required> <br>
                            <span>اسم الشركة</span>
                            <input type="text"  name="company" value="<?= $job_pub ?>" readonly  required> 
                            <input type="text"  name="stud_id" value="<?= $user_info['Id'] ?>" hidden  required> <br>
                            <span>اسم الوظيفة</span>
                            <input type="text"  name="job_name"  value="<?= $job_name ?>" readonly  required> <br>
                            
                            <span>الاختصاص الدراسي</span>
                            <input type="text"  name="grade" value="<?= $user_info['grade'] ?>" readonly  required> <br>
                            
                            <?php
                                $q2 = "SELECT * FROM `apply` WHERE id = :id AND stud_id = :stud_id";
                                $stmt2 = $pdo->prepare($q2);
                                $stmt2->bindParam(":id" , $work_id);
                                $stmt2->bindParam(":stud_id" , $user_info['Id']);
                                $stmt2->execute();
                                $result = $stmt2->fetch();
                                if($result){
                                    echo "<button  disabled style='background-color:grey;'>تم التقديم مسبقا</button>";
                                }else{
                                    echo "<button type='submit' style='background-color: #009879;'>تأكيد التقديم</button>";
                                }
                                $stmt = null;
                                exit();
                                die();
                            ?>
                        </form>
                    </section>
                </div>
                
                
            </div>
            
        </body>
        </html>
        
    <?php
    
   
}
else{
    header("Location: login.php");
    exit();
    die();
}

?>