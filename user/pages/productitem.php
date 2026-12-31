<?php 
    session_start();
    // var_dump($_GET["productID"]);
    $loggedIn = false;
    if (isset($_COOKIE['user_info'])) {
        $loggedIn = true;
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/productItem.css">
</head>
<body>

    <div class="card">
        <div class="container">
            <?php   
                $env = parse_ini_file('../../.env');
                $user = $env['DATABASE_USER'];
                $pass = $env['DATABASE_PASSWORD'];
                $db = $env['DATABASE'];
                $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

                $sql = "SELECT * FROM products WHERE prodID = " . $_GET['productID'];
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    $product = json_decode($row["prodInfo"], true);
                    echo "<img class='itemImg' src='".$product["ItemImg"]."'/>";
                    echo "<div>";
                    echo "<h1>".$product["ItemName"]."</h1>";
                    echo "<hr>";
                    echo "<p>".$product["ItemDescription"]."</p>";
                    echo "<p>Size: ". $product["ItemSize"] . "</p>";
                    echo "<p>Price: ₱". $product["ItemPrice"] . "/d</p>";
                    echo "</div>";
                    echo "<div>";
                    echo "</div>";
                    echo "<div class='grid'>";
                    if ($loggedIn){
                        echo "<a href='subPages/addcart.php?ID="  . $row['prodID'] . "&returnUrl=" . urlencode('/PatriciaStyles/user/?page=View&productID=' . $row['prodID']) .  "' target='_top' style='background-color: hsl(215, 86.40%, 59.60%);'> Add to cart </a> <br>";

                    }
                    // echo "<a href='../?page=Home' target='_top'></a>";
                    echo "<a href='../?page=Home' target='_top'>Return </a>";
                    echo "</div>";
                //     echo "<div class='homeCard' onclick=\"top.window.location.href='../.?page=View&productID=".$row["prodID"]."'\">";
                //     echo "<img src='" . $product["ItemImg"] . "' alt='" . $product["ItemName"] . "' class='itemImg'>";
                //     echo "<p class='itemName'>" . $product["ItemName"] . "</p>";
                //     echo "<hr>";
                //     echo "<p class='itemDesc'>" . $product["ItemDescription"] . "</p>";
                //     echo "</div>";
                }
                $conn->close()
            ?>
        </div>
    </div>

</body>
</html>
