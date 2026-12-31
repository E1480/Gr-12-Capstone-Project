<!DOCTYPE html>
<?php
    $pageTitle = "Login";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/formstyle.css">
    <title>Patricia's Style</title>
</head>
<body>
<div class="container">
        <div class="card">
            <a href="../" target="_top" class="close">x</a>
            <!-- <a href="../../?page=Users" target="_top" class="no">Cancel</a> -->

            <img src="../logo/logo.jpg" alt="" class="logo">
            <h1><?php echo $pageTitle ?></h1>
            <form action="login.php" method="post" class="login">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="submit" value=<?php echo $pageTitle ?> class="forSubmit">
                <p>Don't have an account yet? <a href="register.php">Register</a></p>
                <p id="error" style="color:red;"></p>
            </form>
        </div>
    </div>
</body>

</html>



<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $env = parse_ini_file('../../.env');
    $user = $env['DATABASE_USER'];
    $pass = $env['DATABASE_PASSWORD'];
    $db = $env['DATABASE'];
    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

    $email = $_POST['email'];
    $password = $_POST['password'];
    $checkValid = "SELECT userID, userEmail, userPassword FROM user WHERE userEmail = '{$email}' AND userPassword = '{$password}'";
    $result = $conn->query($checkValid); 
    if ($result->num_rows > 0){
        while($row = $result->fetch_assoc()) {
            $userID = $row["userID"];
        }
        $conn->close();
        header("location: subPages/cookie.php?id=$userID");
    }
    if ($result->num_rows === 0){
        echo '<script>document.getElementById("error").innerHTML = "*Incorrect Email or Password";</script>';
        $conn->close();
    }
}
?>

