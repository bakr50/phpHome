<?php
session_start();
$name="";
$username="";
$email="";
$password="";
$rpassword="";
$error=null;
$_SESSION["visit"]=isset($_SESSION["visit"]) ? $_SESSION["visit"]+1 :1; 
if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(isset($_POST["send"])){
$name=$_POST["name"];
$username=$_POST["username"];
$email=$_POST["email"];
$password=$_POST["password"];
$rpassword=$_POST["rpassword"];



if($password !== $rpassword){
    $error="كلمة المرور غير متطابقة";
}else if(!preg_match("/(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])/",$password)){
$error="كلمة المرور يجب ان تحتوي على حرف صغير وكبير ورقم ";
}else{
    $seccess=true;
}





    }
}



?>




<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نموذج التسجيل</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="visit">
<h3><?php echo $_SESSION["visit"]? $_SESSION["visit"] : "";?></h3>
</div>
<?php if(!isset($seccess)):?>
    <div class="form-container">
        <h2>تسجيل حساب جديد</h2>
        <form  method="post">
            <div class="mes">
                <h4><?php if(isset($error)) echo $error;
                unset($error);
                ?></h4>
            </div>
            <div class="form-group">
                <label for="fullname">الاسم الكامل</label>
                <input type="text" id="fullname" name="name" placeholder="اكتب اسمك الكامل" required>
            </div>

            <div class="form-group">
                <label for="username">اسم المستخدم</label>
                <input type="text" id="username" name="username" placeholder="اسم المستخدم" required>
            </div>

            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" placeholder="example@email.com" required>
            </div>

            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" placeholder="********" required>
            </div>

            <div class="form-group">
                <label for="confirm">تأكيد كلمة المرور</label>
                <input type="password" id="confirm" name="rpassword" placeholder="أعد إدخال كلمة المرور" required>
            </div>

            <button type="submit" name="send">تسجيل الآن</button>
        </form>
    </div>
    <?php endif;?>
    <?php if(isset($seccess)):?>
        <div class="parent">
<table>
    <tr>
        <th>name</th>
        <th>username</th>
        <th>email</th>
        <th>password</th>
    </tr>
    <tr>
        <td> <?php echo $name?></td>
        <td> <?php echo $username?></td>
        <td> <?php echo $email?></td>
        <td> <?php echo $password?></td>
    </tr>
</table>


        </div>


        <?php endif;?>
</body>

</html>
