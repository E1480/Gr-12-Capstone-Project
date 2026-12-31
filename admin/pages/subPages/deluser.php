<?php
    $env = parse_ini_file('../../../.env');
    $user = $env['DATABASE_USER'];
    $pass = $env['DATABASE_PASSWORD'];
    $db = $env['DATABASE'];
    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

    $sql = "SELECT * FROM user WHERE userID = " . $_GET['ID'];
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $userName = $row['userFName'] . " " . $row['userLName'];
    } else {
        echo "No user found with the given ID.";
        exit;
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/delUser.css">
</head>
<body id="body">
    
    <main>
        <div class="container">
            <div class="card">
                <form method="POST" action=<?php echo "./deluser.php?ID=".$_GET['ID']?> class="form" enctype="multipart/form-data">
                    <input type="text" name="ID" id="ID" value="<?php echo $_GET['ID']?>" disabled hidden>
                    <h1 class="is-size-1">Are you sure you want to delete the user: <?php echo $userName;?>?</h1>
                    <input type="hidden" name="ID" value="<?php echo htmlspecialchars($_GET['ID']); ?>">
                    <div class="columns">
                        <div class="column is-half">
                           <input type="submit" value="Delete" name="Delete" class="button is-danger is-fullwidth">
                        </div>
                        <div class="column is-half">
                            <a href="../../?page=Users" target="_top" class="button is-fullwidth is-primary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>

<?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
       
        $ID = preg_replace('/\s+/', '', $_POST['ID']);
        $sql = "DELETE FROM user WHERE userID = '$ID'";
        if ($conn->query($sql) === TRUE) {  
            echo "<script>top.window.location.href='../../?page=Users';</script>";
        } else {
        }
    }


?>