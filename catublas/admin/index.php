<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

    <title>Admin Login</title>
</head>
<body>
<div class="container">
<h1>Login  Page for admin</h1>

<form action="adminprocess.php" method="POST">
    <label> Email </label> </br>
    <input type="email" name="email" required placeholder="Email Here.."></p>
    
    <label> Password </label> </br>
    <input type="password" name="pass" required placeholder="Password Here.."></p>

    <input type="submit" name="admin_login" value="LOGIN">
</div>
</body>
</html>