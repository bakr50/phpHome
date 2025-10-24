<?php 
session_start();
function calfat(int $m): float{
if($m<=0) return 0;
else if($m<=5) return $m*3;
else if($m<=10) return 5*3 + ($m-5) *2;
else if($m<=20)return 5*3 + 5*2 + ($m-10) *1.5;
else return 5*3 + 5*2 + 10*1.5 + ($m-20) *1;
}

if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(isset($_POST["send"])){
        if(isset($_POST["man"]) && is_numeric($_POST["man"]) && $_POST["man"] >0 ){
$_SESSION["sum"]=calfat($_POST["man"]);
$_SESSION["man"]=$_POST["man"];


        }else{
            $_SESSION["mes"]="الرجاء ادخال دقائق صحيحة";
        }
    }
    if(isset($_POST["reg"])){
$reg =$_POST["reg"];
$pat="/(^[a-zA-Z]+_*[A-Za-z]+)\.([a-zA-z0-9_$]+)\.([a-z]{3}$)/";
if(preg_match($pat,$reg,$arr)){
    $_SESSION["reg_mess"]="عنوان الويب صحيح";
}else{
    
    $_SESSION["reg_mess"]="  عنوان الويب غير صالح ";

}





    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
    crossorigin="anonymous">
    <link rel="stylesheet" href="index.css">
</head>
<body>
<nav class="navbar navbar-light">
  <form class="container-fluid justify-content-start">
    <button class="btn btn-outline-dark p-3 me-2" type="button"><a href="#loop">Prime number</a></button>
    <button class="btn btn-outline-dark p-3 me-2" type="button"><a href="#second">حساب الفاتورة</a></button>
    <button class="btn btn-outline-dark p-3 me-2" type="button"><a href="#parentReg"> عناوين الويب</a></button>
    <button class="btn btn-outline-dark p-3 me-2" type="button"><a href="#tableMult">  جدول الضرب</a></button>
  </form>
</nav>


<div class="loop">
    <div>
            <button type="button"  class="btn btn-dark">For</button>
        <?php
    for($i=2 ; $i<=100 ; $i++){
        $f=false;
for($j=2 ;$j<=$i/2 ; $j++){
    if($i%$j==0){
$f=true;
        break;
    }
}
if(!$f){
    echo "<p class='prime'> the number is prime ::$i  </p>";
}


    }
    ?></div>
    <div>
            <button type="button"  class="btn btn-dark">while</button>
        <?php

        $i=2;
        while($i<=100):
$f=false;
$j=2;
while($j<=$i/2){
if($i%$j==0){
    $f=true;
    break;
}
$j++;
}
if(!$f){
    echo "<p class='prime'>the number is prime :: $i</p>";
}
$i++;
endwhile;
    ?></div>
    <div>
            <button type="button"  class="btn btn-dark">do While</button>
        <?php
        $i=2;
        do{
$f=false;
$j=2;
do{
if($i%$j==0){
    $f=true;
    break;
}
$j++;

}while($j<=$i/2);
if(!$f){
    echo "<p class='prime'> the number is prime ::$i  </p>";
}
$i++;
        }while($i<=100);

    ?></div>

</div>

<div class="parentFat" id="second">
<div class="man-table">
<div class="mas">
    <p>
<?php 

if(isset($_SESSION["mes"])){
    echo $_SESSION["mes"];
}
unset($_SESSION["mes"]);
?>

    </p>
</div>

<div class="manMan">
<h3>الدقائق</h3>
<h3>السعر </h3>
<h3>الاجمالي</h3>

</div>
<div class="man-five">
    <p>5</p>
    <p>3</p>
    <p>15</p>
</div>
<div class="man-five">
    <p>6-10</p>
    <p>2</p>
    <p>10</p>
</div>
<div class="man-five">
    <p>11-20</p>
    <p>1.5</p>
    <p>15</p>
</div>
<div class="man-five">
    <p>more 20</p>
    <p>1</p>
    <p>inift</p>
</div>
<div class="div">
<p>اجمالي الدقائق <span><?php if(isset($_SESSION["man"]))echo $_SESSION["man"];?></span></p>
<p></p>
<p>الاجمالي : <span><?php if(isset($_SESSION["sum"])) echo $_SESSION["sum"];?></span></p>
</div>

</div>
<div class="insertMan">
    <form action="" method="post">
<div class="man-form">
    <label for="man">ادخال كم عدد الدقائق</label>
    <input type="number" name="man" id="man"> 
<button type="submit" name="send">send</button>
</div>


</div>


</div>
<div class="parent-reg" id="parentReg">
<div class="res">
<p> <?php 
if(isset($_SESSION["reg_mess"]))echo $_SESSION["reg_mess"];
unset($_SESSION["reg_mess"]);
?></p>
</div>
<div class="insert-reg">

<div class="parent-insert">
    <label for="reg">insert reg</label>
    <input type="text" name="reg" id="reg"> 
<button name="send-reg">send</button>
</div>

</div>



</div>
<div class="table-mult" id="tableMult">
<table>
    <?php 
for($i=0 ; $i<=12 ; $i++){

        echo "<tr>";

for($j=0 ; $j<=12 ; $j++){
$m=$i*$j;
echo "<td>$j * $i = $m</td>";
}
echo "</tr>";

}
    ?>

</table>



</div>



    </form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" 
crossorigin="anonymous"></script>
</body>
</html>