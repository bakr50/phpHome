<?php
require "conn.php";
$datas=mysqli_fetch_all(mysqli_query($conn,"SELECT * FROM `name`"),MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <link rel="stylesheet" href="display.css">
</head>
<body>
<div class="parent">
    <div class="table">
<table border="1" >
<tr>
    <th>name</th>
    <th>username</th>
    <th>email</th>
    <th>address</th>
    <th>all edit</th>
</tr>
<?php foreach($datas as $data):?>
    <tr>
<td><?php echo $data['name']?></td>
<td><?php echo $data['username']?></td>
<td><?php echo $data['email']?></td>
<td><?php echo $data['address']?></td>
<td class="link-icon">
    <a href="edit.php?id=<?php echo $data['id']; ?>">
        <i class="fa-solid fa-user-pen"></i>
    </a>

    <a href="del.php?id=<?php echo $data['id']; ?>">
        <i class="fa-solid fa-trash"></i>
    </a>
</td>

</tr>
<?php endforeach;?>

</table>


    </div>
</div>

<button onclick="window.location.href='index.php'">
  <p>Add user</p>
  <svg
    xmlns="http://www.w3.org/2000/svg"
    class="h-6 w-6"
    fill="none"
    viewBox="0 0 24 24"
    stroke="currentColor"
    stroke-width="4"
  >
    <path
      stroke-linecap="round"
      stroke-linejoin="round"
      d="M14 5l7 7m0 0l-7 7m7-7H3"
    ></path>
  </svg>
</button>

    
</body>
</html>
