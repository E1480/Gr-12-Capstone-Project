<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Patricia's Styles</title>
</head>
<body>
    <main>
    
        <?php
            $keyword = isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '';
            if (empty($keyword) && isset($_SERVER['HTTP_REFERER'])) {
            $urlParts = parse_url($_SERVER['HTTP_REFERER']);
            if (isset($urlParts['query'])) {
                parse_str($urlParts['query'], $queryParams);
                $keyword = isset($queryParams['keyword']) ? htmlspecialchars($queryParams['keyword']) : '';
            }
            }

            echo "<h1>Results for '" . $keyword . "'</h1>";
            echo "<div class='container'>";
            echo "<div class='grid'>";
            
            $env = parse_ini_file('../../.env');
            $user = $env['DATABASE_USER'];
            $pass = $env['DATABASE_PASSWORD'];
            $db = $env['DATABASE'];
            $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

            $sql = "SELECT * FROM products";
            $result = $conn->query($sql);

            while ($row = $result->fetch_assoc()) {
            $product = json_decode($row["prodInfo"], true);

            if (!isset($product["ItemTags"]) || empty($product["ItemTags"])) {
                continue;
            }
            // echo print_r(explode(',', $product["ItemTags"]), true);
            if (isset($product["ItemTags"])) {
                $tags = array_map('trim', explode(',', strtolower($product["ItemTags"])));
                if (in_array(strtolower(trim($keyword)), $tags)) {
                    echo "<div class='homeCard' onclick=\"top.window.location.href='../.?page=View&productID=" . $row["prodID"] . "'\">";
                    echo "<img src='" . $product["ItemImg"] . "' alt='" . $product["ItemName"] . "' class='itemImg'>";
                    echo "<p class='itemName'>" . $product["ItemName"] . "</p>";
                    echo "<hr>";
                    echo "<p class='itemDesc'>" . $product["ItemDescription"] . "</p>";
                    echo "</div>";
                }
            }
            }

            $conn->close();
        ?>
                </div>
            </div>
    </main>
</body>


