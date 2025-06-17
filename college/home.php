<?php

require_once("../public/config.php");
session_start();
 if(isset($_SESSION['college_info']) ){
    $user_info = $_SESSION['college_info'];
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
                    background-color:#009879 ;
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
                    transition: all .3s linear;
                    border: none;
                }
                button:hover{
                    
                    box-shadow: 3px 3px 1px white;
                }
                td a{
                    padding: 6px 10px;
                    background-color:#009879;
                    margin: 5px;
                    color: white;
                    cursor: pointer;
                    border-radius: 1px;
                    transition: all .4s linear;
                    text-decoration: none;
                }
                td a:hover{
                    box-shadow: 3px 3px 1px #dc3545;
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
                    padding: 5%;
                    align-items: center;
                    flex-direction: column;
                }

                table{
                    border-collapse: collapse;
                    font-size: 1em;
                    border-radius: 5px 5px 0 0;
                    box-shadow: 0px 0px 20px rgba(0, 0, 0, .15);
                }
                table thead tr{
                    background-color: #009879;
                    color: #ffffff;
                    font-weight: bold;
                }
                table th,
                table td{
                    padding: 12px 15px;
                    text-align: center;
                }
                table tbody tr{
                    border-bottom: 1px solid #dddddd;
                }
                table tbody tr:nth-of-type(even){
                    background-color: #f3f3f3;
                    color: #009879;
                    
                }
                table tbody tr:last-of-type{
                    border-bottom: 2px solid #009879;
                }
                .a:hover{
                    box-shadow: 3px 3px 1px #009879;
                }
                td p{
                    width: 300px;
                  
                    overflow: hidden;
                    line-break: normal;
                    word-wrap: break-word;
                    text-align: start;
                    
                    
                }
            </style>
            
        </head>
        <body>
            <div class=".container">
                <div class="nav">
                    <h3>  اسم المستخدم : <?= $user_info['username'] ?> </h3>
                    <form action="logout.php" method="post">
                        <button type="submit">تسجيل الخروج</button>
                    </form>
                </div>
                <div class="main">
                    <div class="main1">
                    <h1 style="color:#009879; border-bottom:5px solid #009879; padding:10px;">نظام التقويم التتبعي - مشرف الجامعة</h1>
                    <h2 style="margin: 40px 10px 0px 10px;">مرحبا بك يا <?= $user_info['name'] ?> </h2>
                    <p style="margin: 10px; line-height:40px; font-size:19px; ">  اهلا بك وشكرا لك على اختيارك لنا من خلال استخدام هذا النظام يوفر لك عدة ميزات يمكنك الاستفادة منها لتسهيل عليك
                        الكثير من المهام التي كانت تتم بشكل حضوري وتوفر عليك الوقت ايضا. يتيح لك هذا النظام عرض جميع معلومات الخريجين المسؤول عنهم وايضا يمكنك كتابة وارسال تقرير مع التقييم لعملهم. 
                    </p>
                    </div>
                    <div>
                        <img src="../public/pic1.png" alt="">
                    </div>
                    
                    
                </div>



                <div class="info" >
                    <div style="margin: 20px;">
                        <table>
                            <h3 style="margin: 80px 0px 10px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;" >عرض معلومات الخريجين</h3>
                            <thead>
                                <tr>
                                    <td>الاسم الكامل</td>
                                    <td>الايميل</td>
                                    <td>التخصص الدراسي</td>
                                    <td>المعدل</td>
                                    <td>العمليات</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $q = "SELECT * FROM student";
                                    $stmt = $pdo->prepare($q);
                                    $stmt->execute();
                                    $result = $stmt->fetchAll();
                                    foreach($result as $row){
                                        ?>
                                         <tr>
                                            <td><?= $row['name'] ?></td>
                                            <td><?= $row['email'] ?></td>
                                            <td><?= $row['grade'] ?></td>
                                            <td><?= $row['avg'] ?></td>
                                            <td><a href="report.php?id=<?= $row['id'] ?>">كتابة تقرير</a></td>
                                        </tr>
                                        <?php
                                    }
                                    $stmt = null;
                                    
                                ?>
                            
                            
                            </tbody>
                        </table>
                    </div>
                    <div>
                            <div class="card">
                                <h3 style="margin: 80px 0px 10px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;">التقارير التي كتبتها</h3>
                              
                                        
                                       
                                    <table >
                                        <thead>
                                            <tr>
                                                <td>اسم الخريج</td>
                                                <td>التقرير</td>
                                                <td>التاريخ</td>
                                                <td>العمليات</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php
                                $q = "SELECT * FROM report WHERE college_name = :name";
                                $stmt = $pdo->prepare($q);
                                $stmt->bindParam(":name" , $user_info['name']);
                                $stmt->execute();
                                $result = $stmt->fetchAll();
                                if($result){
                                    foreach($result as $row){
                                            ?>
                                            <tr>
                                                <td><?= $row['name'] ?></td>
                                               
                                                <td><p ><?= $row['msg'] ?></p></td>
                                                <td><?= $row['date'] ?></td>
                                                <td><a class="a" href="delete.php?id=<?= $row['id'] ?>" style="background-color: #dc3545; ">حذف التقرير</a></td>
                                            </tr>
                                        </tbody>
                                            <?php
                                               }
                                }
                                        ?>
                                    </table>
                                        
                                 
                               
                                
                            </div>
                    </div>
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