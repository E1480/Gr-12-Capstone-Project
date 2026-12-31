<?php
    $pageTitle = "Register";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/formstyle.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <a href="../index.php?login=false" target="_top" class="close">x</a>
            <h2><?php echo $pageTitle ?></h2>
            <img src="../logo/logo.jpg" alt="" class="logo">
            <form action="register.php" method="post">
                <p id="error" style="color: red;"></p>
                <input type="text" name="userFname" id="userFname" class="userFname" placeholder="First Name*" required>
                <input type="text" name="userLname" id="userLname" class="userLname" placeholder="Last Name*" required>
                <input type="text" name="middleinitial" id="middleinitial" class="middleinitial" placeholder="Middle Initial">
                <input type="email" name="email" id="email" class="email" placeholder="Email*" required>
                <input type="password" name="password" id="password" class="password" placeholder="Password*" required>
                <input type="text" name="address" id="address" class="address" placeholder="Address*" required>
                <select name="gender" id="genders" class="gender">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <input type="text" name="phone" id="phone" class="phone" placeholder="Phone*" pattern="[0-9]{11}" required>
                <input type="submit" value=<?php echo $pageTitle ?> class="forSubmit">
                <p>Already have an account? <a href="login.php">Login</a>.</p>
                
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
    // $user = "root";
    // $pass = "";
    // $db = "patriciastyles";
    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

    // "Query me daddy~!" says PHP lovingly. 
    $firstName = $_POST['userFname'];
    $lastName = $_POST['userLname'];
    $email = $_POST['email']; //    <-- We are checking this one
    $password = $_POST['password'];
    $address = $_POST['address'];
    $middleInitial = $_POST['middleinitial'];
    $gender = $_POST['gender'];
    $phoneNum = $_POST['phone'];        
    
    $emailCheck = "SELECT userEmail FROM user WHERE userEmail = '{$email}'";
    $result = $conn->query($emailCheck);
     
    if($result->num_rows > 0){
        echo "<script>
    document.getElementById('error').innerHTML = '*Email Already used';
    document.getElementById('userFname').value = '{$firstName}';    
    document.getElementById('userLname').value = '{$lastName}';
    document.getElementById('middleinitial').value = '{$middleInitial}';
    document.getElementById('email').value =  '{$email}';
    document.getElementById('gender').value = '{$gender}'
    document.getElementById('phone').valuSe =  '{$phoneNum}';
    document.getElementById('address').value = '{$address}';</script>";
    $conn->close();
    }
    else{
        $sql = "INSERT INTO `user`(`userID`, `userFName`, `userLName`, `userMI`, `userEmail`,`userPassword`, `userAddress`, `userGender`, `userPhone`, `userType`) VALUES (NULL,'{$firstName}','{$lastName}','{$middleInitial}','{$email}','{$password}','{$address}','{$gender}',{$phoneNum},'User')";
        $conn->query($sql);
        $conn->close();
        echo "<script>
            console.log('Registration successful!');
            window.location.href = 'login.php';
        </script>";
    }
}
 
?>
