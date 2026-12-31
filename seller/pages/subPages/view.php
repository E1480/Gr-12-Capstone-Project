<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/view.css">
</head>
<body>

<main>
<div class="content">
<div class="card">
        <div class="container">
            <?php   
                $user = "root";
                $pass = "";
                $db = "patriciastyles";
                $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

                $sql = "SELECT * FROM products WHERE prodID = " . $_GET['ID'];
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    $product = json_decode($row["prodInfo"], true);
                    echo "<img class='itemImg' src='../".$product["ItemImg"]."'/>";
                    echo "<div>";
                    echo "<h1>".$product["ItemName"]."</h1>";
                    echo "<hr>";
                    echo "<p>".$product["ItemDescription"]."</p>";
                    echo "</div>";
                    echo "<div>";
                    echo "</div>";
                    echo "<div>";
                    echo "<a href='../../?page=Products' target='_top' class='is-primary button'>Back</a>";
                    echo "</div>";
                }
                $conn->close()
            ?>
        </div>
    </div>
</div>
</main>

</body>
</html>