<?php

require_once("../public/config.php");
session_start();
 if(isset($_SESSION['student_info']) ){
    $user_info = $_SESSION['student_info'];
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
                    background-color:#dc3545;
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
               
                
                .main{
                    display: flex;
                    justify-content: space-around;
                    align-items: center;
                    height: fit-content;
                    padding: 5%;
                   
                    
                }
                .main1{
                    padding: 10px;
                    border-radius: 1px;
                    
                    
                }
                .main1 h1{
                    margin: 10px;
                }
                .main2 img{
                    width: 500px;
                    border-radius: 1px;
                    box-shadow: 5px 5px 0px #009879;
                }
                .info{
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    flex-direction: column;
                    padding: 5%;
                }
                td p{
                    width: 300px;
                    
                    overflow: hidden;
                    line-break: normal;
                    word-wrap: break-word;

                }
                .tb1{
                    background-color: #02101d;
                    color: white;
                    padding: 5px;
                    
                }
                .tb1 td{
                    box-shadow: 0px 0px 2px white;
                    
                    
                }
                .btn{
                    padding:6px 16px;
                    background-color:#009879;
                    border-radius: 2px;
                    font-size:17px;
                    color: white;
                    margin: 10px;
                    text-decoration: none;
                    transition: .3s linear;
                }
                .btn:hover{
                    box-shadow: 3px 3px 1px #dc3545;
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
                    <h1 style="color:#009879; border-bottom: 5px solid #009879; padding:10px;">نظام التقويم التتبعي للخريجين</h1>
                    <h2 style="margin: 40px 10px 0px 10px;">مرحبا بك يا <?= $user_info['name'] ?></h2>
                    <p style="margin: 10px; line-height:40px; font-size:19px; ">  اهلا بك وشكرا لك على اختيارك لنا من خلال استخدام هذا النظام يوفر لك عدة ميزات يمكنك الاستفادة منها لتسهيل عليك
                        الكثير من المهام التي كانت تتم بشكل حضوري وتوفر عليك الوقت ايضا. يتيح لك هذا النظام رؤية التقارير والتقييم التي تكتب عنك من قبل مشرف الجامعة وايضا عرض الوظائف التي تناسبك والتقديم عليها. 
                    </p>
                    </div>
                    <div class="main2">
                        <img src="../public/pic2.png" alt="">
                    </div>
                    
                    

                </div>



                <div class="info">
                    
                     <div class="card">
                                <h3 style="margin: 10px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;">التقارير المكتوبة عنك</h3>  
                                    <table >
                                        <thead>
                                            <tr>
                                                <td>اسم المشرف</td>
                                                <td>نوع التقييم</td>
                                                <td>التقرير</td>
                                                <td>التاريخ</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                $q = "SELECT * FROM report WHERE stud_id = :id";
                                $stmt = $pdo->prepare($q);
                                $stmt->bindParam("id" , $user_info['Id']);
                                $stmt->execute();
                                $result = $stmt->fetchAll();
                                if($result){
                                    foreach($result as $row){
                                        ?>
                                            <tr>
                                                <td><?= $row['college_name'] ?></td>
                                                <?php
                                                    if($row['rate'] == "جيد"){
                                                        ?>
                                                        <td style="background-color:#009879; color:white; "><?= $row['rate'] ?></td>
                                                        <?php
                                                    }
                                                    else{
                                                        ?>
                                                        <td style="background-color: #dc3545; color:white"><?= $row['rate'] ?></td>
                                                        <?php
                                                    }
                                                ?>
                                                <td><p class="p"><?= $row['msg'] ?></p></td>
                                                <td><?= $row['date'] ?></td>
                                            </tr>
                                        </tbody>
                                        <?php
                                    }
                                    
                                }
                                    ?>   
                                    </table>
                                      
                                
                                
                    </div>
                    <section class="form">
                        <div style="margin: 20px;">
                        <table class="tb2">
                            <h3 style="margin: 80px 0px 10px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;" >عرض الوظائف المتاحة</h3>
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
                                    $q = "SELECT * FROM jobs  ";
                                    $stmt = $pdo->prepare($q);
                                    $stmt->execute();
                                    $result = $stmt->fetchAll();
                                    if($result){
                                        foreach($result as $row){
                                            ?>
                                             <tr>
                                                <td><?= $row['name'] ?></td>
                                                <td><?= $row['job'] ?></td>
                                                <td><?= $row['req'] ?></td>
                                                <td><p><?= $row['info'] ?></p></td>
                                                <td><?= $row['date'] ?></td>
                                                <td><a class="btn" href="apply.php?id=<?= $row['id'] ?>">تقديم </a></td>
                                            </tr>
                                            <?php
                                        }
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