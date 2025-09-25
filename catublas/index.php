
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">

    <title></title>
</head>
<body>
<div class="form-container">

    
    <h1> Welcome to Login Page! </h1>
    
    <form action="process.php" method="POST">

    <labe>Email</label></br>
    <input type="email" name="login_email" required placeholder="Enter Email Here!.">
    </br></br>

    <labe>Password</label></br>
    <input type="password" name="login_pass" required placeholder="Enter Password Here!.">
    </br></br>

    <input type="submit" name="login" value="LOGIN">

    <p><a href="reg.php"> Click Here to Register </a></p>
</div>
</form>

</body>
</html>