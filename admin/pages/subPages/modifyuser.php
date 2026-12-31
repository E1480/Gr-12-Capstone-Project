 

<?php
    // Database connection
    $env = parse_ini_file('../../../.env');
    $user = $env['DATABASE_USER'];
    $pass = $env['DATABASE_PASSWORD'];
    $db = $env['DATABASE'];

    $conn = new mysqli("localhost", $user, $pass, $db);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM user WHERE userID =" . $_GET['ID'];
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $userID = $row["userID"];
            $userFName = $row["userFName"];
            $userLName = $row["userLName"];
            $userMI = $row["userMI"];
            $userEmail = $row["userEmail"];
            $userPassword = $row["userPassword"];
            $userAddress = $row["userAddress"];
            $userGender = $row["userGender"];
            $userPhone = $row["userPhone"];
            $userType = $row["userType"];
        }
    } else {
        echo "0 results";
    }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en" style="overflow: hidden;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/modifyuser.css">
</head>
<body>

    <main>
         <div class="content" style="max-height: 80vh; overflow-y: auto;">
            <form action="modifyuser.php?ID=<?php echo $_GET['ID'];?>" method="POST">
                <div class="box has-text-centerd">
                    <h1>ID:<?php echo $userID?></h1>
                    <div class="field">
                        <label for="userFName" class="label">First Name:</label>
                        <div class="control">
                            <input type="text" name="userFName" value="<?php echo $userFName?>" class="input">
                        </div>
                    </div>
                    <div class="field">
                        <label for="userLName" class="label">Last Name:</label>
                        <div class="control">
                            <input type="text" name="userLName" value="<?php echo $userLName?>" name="LName" id="LName" class="input">
                        </div>
                    </div>
                    <div class="field">
                        <label for="userMI" class="label">Middle Initial</label>
                        <div class="control">
                            <input type="text" name='userMI' value="<?php echo $userMI?>" class="input" name="MI">
                        </div>
                    </div>
                    <div class="field">
                        <label for="userEmail" class="label">Email:</label>
                        <div class="control">
                            <input type="text" name="userEmail" value="<?php echo $userEmail?>" name="Email" class="input">
                        </div>
                    </div>
                    <div class="field">
                        <label for="Password" class="label">Password:</label>
                        <div class="control">
                            <input type="text" value="<?php echo $userPassword;?>" name="Password" disabled class="input">
                        </div>
                    </div>
                    <div class="field">
                        <label for="userAddress" class="label">Address:</label>
                        <div class="control">
                            <input type="text" name="userAddress" value="<?php echo $userAddress;?>" class="input" name="Address">
                        </div>
                    </div>
                    <div class="field">
                        <label for="userGender" class="label">Gender:</label>
                        <div class="control">
                            <select name="userGender">
                                <option value="Male" <?php if($userGender == 'Male') echo 'selected'; ?>>Male</option>
                                <option value="Female" <?php if($userGender == 'Female') echo 'selected'; ?>>Female</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label for="userPhone" class="label">Phone Number:</label>
                        <div class="control">
                            <input type="number" name="userPhone" value="<?php echo $userPhone;?>" class="input">
                        </div>
                    </div>
                    <div class="field">
                        <button type="submit" class="button is-success">Update</button>
                        <a href="" onclick="window.top.location.href='../../?page=Users'" class="button">Canel</a>
                    </div>
                </div>
            </form>
        </div>
    </main>
</body>
</html>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $userFName = $_POST['userFName'];
    $userLName = $_POST['userLName'];
    $userMI = $_POST['userMI'];
    $userEmail = $_POST['userEmail'];
    $userPassword = $_POST['userPassword'];
    $userAddress = $_POST['userAddress'];
    $userGender = $_POST['userGender'];
    $userPhone = $_POST['userPhone'];
    $userType = $_POST['userType'];

    // Database connection
    $conn = new mysqli("localhost", $user, $pass, $db);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "UPDATE user SET 
            userFName='$userFName', 
            userLName='$userLName', 
            userMI='$userMI', 
            userEmail='$userEmail', 
            userPassword='$userPassword', 
            userAddress='$userAddress', 
            userGender='$userGender', 
            userPhone='$userPhone', 
            userType='$userType' 
            WHERE userID=" . $_GET['ID'];

    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
        echo "<script> window.top.location.href='../../?page=Users'; </script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $conn->close();
}

?>