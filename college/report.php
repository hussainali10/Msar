<?php

require_once("../public/config.php");
session_start();
 if(isset($_SESSION['college_info']) ){
    $user_info = $_SESSION['college_info'];
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $q = "SELECT * FROM student WHERE id = :id";
        $stmt = $pdo->prepare($q);
        $stmt->bindParam(":id" , $id);
        $stmt->execute();
        $result = $stmt->fetch();
        $stud_name = $result['name'];
        $stud_grade = $result['grade'];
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
                    font-weight: bold;
                }
                .nav{
                    display: flex;
                    justify-content: space-around;
                    align-items: center;
                    background-color: #009879;
                    padding: 5px;
                    
                    
                }
                .nav h3{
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
                
                .main{
                    display: flex;
                    justify-content: start;
                    align-items: center;
                    height: 50vh;
                    flex-direction: column;
                    
                }
                .form{
                    min-width: 400px;
                    margin: 0 auto;
                    padding: 10px 40px;
                    border: 1px solid #ccc;
                    box-shadow: 5px 5px 5px #009879;
                    
                }
                input[type="text"] {
                    width: 100%;
                    padding: 10px;
                    margin: 10px 0;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                }

                input[type="submit"] {
                    background-color: #009879;
                    color: white;
                    padding: 10px 20px;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                    transition: .3s linear;
                }
                input[type="submit"]:hover {
                    box-shadow: 3px 3px 1px #dc3545;
                }
                select{
                    width: 100%;
                    padding: 10px;
                    margin: 10px 0;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                }
                textarea{
                    width: 100%;
                    padding: 10px;
                    height: 100px;
                    margin: 10px 0;
                    border: 1px solid #ccc;
                    border-radius: 5px;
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
                    <div style="margin: 20px;">
                        <h3 style="margin: 10px 0px; padding:10px; color:#ffffff; text-align:center; background-color:#009879;">كتابة التقارير</h3>
                        <form class="form" action="report.inc.php" method="post">
                            <!-- Username Input -->
                            <label for="username" >  اسم الخريج</label>
                            <input type="text"  name="name" value="<?= $stud_name ?>" readonly required>
                            <input type="text"  name="id" value="<?= $id ?>" hidden required><br>
                            <input type="text"  name="college_name" value="<?= $user_info['name'] ?>" hidden required><br>
                            <!-- password Input -->
                            <label for="username">كلية الخريج</label>
                            <input type="text"  name="" value="<?= $stud_grade ?>" readonly required ><br>
                            <label style="display: block;">نوع التقرير</label>
                                <select name="rate" id="" required>
                                    <option value="جيد">جيد</option>
                                    <option value="سيء">سيء</option>
                                </select> <br>
                            <textarea name="msg" id="" placeholder="هنا اكتب التقرير" required></textarea> <br>
                            <!-- Submit Button -->
                            <input type="submit" value="ارسل التقرير">

                        </form>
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



