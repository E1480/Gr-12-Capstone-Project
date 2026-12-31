<?php

    $env = parse_ini_file('../../../.env');
    $user = $env['DATABASE_USER'];
    $pass = $env['DATABASE_PASSWORD'];
    $db = $env['DATABASE'];

    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");
    $ID = $_GET['ID'];
    $sql = "SELECT * FROM products WHERE prodID = " . $ID;
    $result = $conn->query($sql);
    if ($result->num_rows > 0){
        while($row = $result->fetch_assoc()) {
            $product = json_decode($row["prodInfo"], true);
            $name = $product["ItemName"];
        }
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/delprod.css">
</head>
<body id="body">

    <main>
        <div class="container">
            <div class="card">
                <h1 style="text-align: center;">Are you sure you want to delete<br><br>'<?php echo $name;?>'?<br><br></h1>
                <div class="options">
                        <a href=<?php echo $_SERVER['REQUEST_URI'] . '&action=del'; ?> class="yes">Yes</a>
                        <div></div> <!-- Spacer 😈 -->
                        <a href="../../?page=Products" target="_top" class="no">Cancel</a>
                </div>
            </div>
        </div>
    </main>
<?php



    $ID = $_GET['ID'];
    $action = @$_GET['action'];

    if($action == 'del'){
        $sql = "SELECT * FROM products WHERE prodID = " . $ID;
        $result = $conn->query($sql);
        if ($result->num_rows > 0){
            while($row = $result->fetch_assoc()) {
                $product = json_decode($row["prodInfo"], true);
                unlink('../'.$product["ItemImg"]);
                $delsql = "DELETE FROM products WHERE prodID = " . $ID;
                $result = $conn->query($delsql);
                echo '<script>top.window.location.href="../../?page=Products";</script>';
            }
        }
    }

    $conn->close()

?>
</body>
</html>