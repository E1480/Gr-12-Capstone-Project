<?php
$env = parse_ini_file('../../.env');
$user = $env['DATABASE_USER'];
$pass = $env['DATABASE_PASSWORD'];
$db = $env['DATABASE'];
if (isset($_COOKIE['user_info'])) {
        $user_info = $_COOKIE['user_info'];
        $user_info = json_decode($user_info, true);
}
$conn = new mysqli("localhost", $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT cart FROM usercart WHERE userID =". $user_info['user_id'];
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/cart.css">
    <title>Patricia's Styles</title>
</head>
<table class="table is-striped is-hoverable is-fullwidth has-text-justified has-text-centered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Price</th>
                <th>Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php

                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        // Kill me.
                        $productIDs = json_decode($row["cart"], true);

                        for ($i = 0; $i < count($productIDs); $i++) {
                            $prodID = (int)$productIDs[$i];

                            $productQuery = $conn->prepare("SELECT * FROM products WHERE prodID = ?");
                            $productQuery->bind_param("i", $prodID);
                            $productQuery->execute();
                            $productResult = $productQuery->get_result();

                            if ($productResult && $productResult->num_rows > 0) {
                                $productRow = $productResult->fetch_assoc();

                                $prodInfo = json_decode($productRow['prodInfo'], true);
                                
                                echo '<tr>';
                                echo "<td><img src='" . htmlspecialchars($prodInfo['ItemImg']) . "' class='cart_img' ></td>";
                                echo "<td>₱" . number_format($prodInfo['ItemPrice'], 2) . "</td>";
                                echo "<td>" . htmlspecialchars($prodInfo['ItemName']) . "</td>";
                                echo "<td>";
                                if ($prodInfo['available'] == '1'){
                                    echo 'Reserved';
                                } else if ($prodInfo['available'] == 'true'){
                                    echo 'Available';
                                }else{
                                    echo 'Unavalable';
                                }
                                echo "</td>";
                                echo "<td>
                                <div class='dropdown is-hoverable is-right'>
                                    <div class='dropdown-trigger'>
                                        <button class='button is-small' aria-haspopup='true' aria-controls='dropdown-menu-". htmlspecialchars($productRow['prodID'])."'>
                                            <img src='../../cdn/ellipsis-h-icon.png' alt='Actions' style='height:20px;width:20px;vertical-align:middle;'>
                                        </button>
                                    </div>
                                    <div class='dropdown-menu' id='dropdown-menu-". htmlspecialchars($productRow['prodID']) ."' role='menu'>
                                        <div class='dropdown-content'>
                                            <a href='subPages/rent.php?ID=". htmlspecialchars($productRow['prodID']). "' class='dropdown-item'>
                                                <img src='../../cdn/edit-icon.png' alt='Edit' style='height:20px;width:20px;vertical-align:middle;margin-right:8px;'> Rent
                                            </a>
                                            <a href='subPages/removecart.php?ID=". htmlspecialchars($productRow['prodID']). "' class='dropdown-item has-text-danger'>
                                                <img src='../../cdn/delete-icon.png' alt='Delete' style='height:20px;width:20px;vertical-align:middle;margin-right:8px;'> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        ";
                                echo '</tr>';
                            }
                        }
                    }
                }
            ?>
        </tbody>
    </table>
</body>
<iFrame src="./bottom.html"></iFrame>
</html>


