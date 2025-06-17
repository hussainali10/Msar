<?php

require_once("../public/config.php");
session_start();
 if(isset($_SESSION['work_info']) ){
    $user_info = $_SESSION['work_info'];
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
                td a{
                    padding: 6px 10px;
                    background-color:rgb(0, 155, 70);
                    margin: 5px;
                    color: white;
                    cursor: pointer;
                    border-radius: 1px;
                    transition: all .4s linear;
                    text-decoration: none;
                }
                td a:hover{
                    box-shadow: 3px 3px 1px #009879;
                }
                
                
                
                .main{
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    height: fit-content;
                    padding: 5%;
                }
                .main1{
                    padding: 10px;
                    border-radius: 1px;
                  
                }
                .main1 h3{
                    margin: 10px;
                }
                div img{
                    width: 500px;
                    border-radius: 1px;
                    box-shadow: 5px 5px 0px #009879;
                }
                .info{
                    display: flex;
                    
                    align-items: center;
                    flex-direction: column;
                }
                .form{
                    padding: 5%;
                }
                .form form{
                    min-width: 400px;
                    
                    padding: 10px 40px;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                    /* background-color: #f9f9f9; */
                    box-shadow: 3px 3px 5px #000324;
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
                    background-color: #ffffff;
                    text-decoration: none;
                    color: #009879;
                    border-radius: 1px;
                    transition:all .4s linear;
                    border-radius: 1px;
                }
                .btn a:hover{
                    box-shadow: 3px 3px 1px #dc3545;
                }
                .btn{
                    display: flex;
                    justify-content: center;
                    align-items: center;
                }
                td p{
                    width: 300px;
                    text-align: start; 
                    overflow: hidden;
                    line-break: normal;
                    word-wrap: break-word;
                }
                table{
                    border-collapse: collapse;
                    font-size: 1em;
                    border-radius: 5px 5px 0 0;
                    box-shadow: 0px 0px 20px rgba(0, 0, 0, .15);
                    text-align: center;
                }
                table thead tr{
                    background-color: #009879;
                    color: #ffffff;
                    font-weight: bold;
                }
                table th,
                table td{
                    padding: 12px 15px;
                }
                table tbody tr{
                    border-bottom: 1px solid #dddddd;
                }
               
                table tbody tr:last-of-type{
                    border-bottom: 2px solid #009879;
                }
                 
            </style>
            
        </head>
        <body>
            <div class=".container">
                <div class="nav">
                    <h3>  اسم المستخدم : <?= $user_info['username'] ?> </h3>
                   <div class="btn">
                   <a href="job.inc.php?id=<?= $user_info['Id'] ?>">نشر وظيفة</a>
                   <form action="logout.php" method="post">
                        <button type="submit">تسجيل الخروج</button>
                    </form>
                   
                   </div>
                    
                </div>
                <div class="main">
                    <div class="main1">
                    <h1 style="color:#009879; border-bottom:5px solid #009879; padding:10px;">نظام التقويم التتبعي - جهة العمل</h1>
                    <h2 style="margin: 40px 10px 0px 10px;">مرحبا بك يا <?= $user_info['name'] ?> </h2>
                    <p style="margin: 10px; line-height:40px; font-size:19px; "> 
                         اهلا بك وشكرا لك على اختيارك لنا من خلال استخدام هذا النظام يوفر لك عدة ميزات يمكنك الاستفادة منها لتسهيل عليك
                        لكثير من المهام التي كانت تتم بشكل حضوري وتوفر عليك الوقت ايضا. يتيح لك هذا النظام نشر اعلان الوظيفة الشاغرة في شركتك وسوف يقدم عليها الخريجين ويمكنك اختيار الافضل بينهم لشركتك حسب المهارات المطلوبة  . 
                    </p>
                    
                    </div>
                    <div>
                        <img src="../public/pic3.png" alt="">
                    </div>
                    
                    
                </div>



                <div class="info" >
                    <section class="form">
                        <div style="margin: 20px;">
                        <table>
                            <h3 style="margin: 10px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;" >عرض الوظائف المنشورة</h3>
                            <thead>
                                <tr>
                                    <td>اسم الشركة</td>
                                    <td>عنوان الوظيفة</td>
                                    <td>التخصص الدراسي</td>
                                    <td>وصف الوظيفة</td>
                                    <td>تاريخ النشر</td>
                                    <td>العمليات</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $q = "SELECT * FROM jobs WHERE name= :name and work_id = :id";
                                    $stmt = $pdo->prepare($q);
                                    $stmt->bindParam(":name" , $user_info['name']);
                                    $stmt->bindParam(":id" , $user_info['Id']);
                                    $stmt->execute();
                                    $result = $stmt->fetchAll();
                                    foreach($result as $row){
                                        ?>
                                         <tr>
                                            <td><?= $row['name'] ?></td>
                                            <td><?= $row['job'] ?></td>
                                            <td><?= $row['req'] ?></td>
                                            <td><p style="line-height: 25px;" ><?= $row['info'] ?></p></td>
                                            <td><?= $row['date'] ?></td>
                                            <td><a style="background-color: #dc3545;" href="delete.php?id=<?= $row['id'] ?>">حذف الوظيفة</a></td>
                                        </tr>
                                        <?php
                                    }
                                    $stmt = null;
                                    die($stmt);
                                ?>
                            
                            
                            </tbody>
                        </table>
                         </div>
                    
                    </section>
                    <section class="form">
                        <div style="margin: 10px;">
                        <table>
                            <h3 style="margin: 10px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;">عرض جميع المتقدمين</h3>
                            <thead>
                                <tr>
                                    <td>اسم المتقدم</td>
                                    <td>عنوان الوظيفة</td>
                                    <td>التخصص الدراسي</td>
                                    <td>شهادة المتقدم</td>
                                    <td>تاريخ التقديم</td>
                                    <td>معلومات الاتصال</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $q2 = "SELECT * FROM `apply`;";
                                    $stmt2 = $pdo->prepare($q2);
                                    $stmt2->execute();
                                    $result = $stmt2->fetchAll();
                                    foreach($result as $row){
                                        ?>
                                         <tr>
                                            <td><?= $row['name'] ?></td>
                                            <td><?= $row['job_name'] ?></td>
                                            <td><?= $row['company'] ?></td>
                                            <td><?= $row['grade'] ?></td>
                                            <td><?= $row['date'] ?></td>
                                            <td><?= $row['email'] ?></td>
                                        </tr>
                                        <?php
                                    }
                                ?>
                            
                            
                            </tbody>
                        </table>
                         </div>
                    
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