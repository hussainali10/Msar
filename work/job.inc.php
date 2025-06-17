<?php

require_once("../public/config.php");
session_start();
 if(isset($_SESSION['work_info']) ){
 $user_info = $_SESSION['work_info'];
    if($_GET['id']){
        $work_id = $_GET['id'];
    }
    ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= $user_info['name'] ?></title>
            <style>
                *{
                    padding:0;
                    margin: 0;
                    box-sizing: border-box;
                    direction: rtl;
                    font-weight: bold;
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
                    border: 1px solid #ccc;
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
                        <h3 style="margin: 10px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;">نشر اعلان الوظيفة</h3>
                        <form action="job.php" method="post">
                            <span>اسم الشركة</span>
                            <input type="text"  name="name" value="<?= $user_info['name'] ?>" readonly  required> 
                            <input type="text"  name="work_id" value="<?= $work_id ?>" hidden  required> <br>
                            <span>اسم الوظيفة</span>
                            <input type="text"  name="job"  required> <br>
                            
                            <span>الاختصاص المطلوب</span>
                            <input type="text"  name="req"  required> <br>
                            <span>معلومات عن الوظيفة</span>
                            <textarea name="info" id="" placeholder="هنا اكتب التقرير" required></textarea> <br>
                            <button type="submit" style="background-color:#009879;">نشر الوظيفة</button>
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