<?php
    include "conn.php";
    session_start();

    $e=$_SESSION['email'];

    $getname=mysqli_query($conn, "SELECT * FROM users WHERE email='$e'");
    while($row=mysqli_fetch_object($getname)){
     
        $id = $row -> id;
         $name = $row -> name;
         $email = $row -> email;
         $pass = $row -> password;
         $pn = $row -> phone_number;
    }
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="update.css">

    <title><?php echo $name;?></title>
</head>
<body>
<nav>
    <a href="userhome.php"> HOME </a>
    <a href=""> GALLERY </a>
    <a href=""> GROUP PROJECT </a>
    <a href="createpost.php"> CREATE POST </a>
    <a href="update_profile.php"> UPDATE PROFILE </a>
    <a href="index.php"> LOGOUT </a>
</nav>

    <div class="form-container">
        <h1>UPDATE PROFILE</h1>

        <form action="process.php?id=<?php echo $id;?>" method="POST">


            <label> Name </label></br>
            <input type="text" name="up_name" value="<?php echo $name;?>" required></p>
            <label> Email </label></br>
            <input type="email" name="up_email" value="<?php echo $email;?>" required></p>
            <label> Password </label></br>
            <input type="password" name="up_pass" value="<?php echo $pass;?>" required></p>
            <label> Phone Number </label></br>
            <input type="text" name="up_pn" value="<?php echo $pn;?>" required></p>

            <input type="submit" value="UPDATE"  name="update_account">

</div>
    
</body>
</html>