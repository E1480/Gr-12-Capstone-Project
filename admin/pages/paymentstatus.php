<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/paymentstatus.css">
</head>
<style>
    th{
        color: white !important;
        background-color: #006dd3 !important;   
    }
</style>
<body>
    <?php include "../top.inc.php";?>
    <main>
        <table class="table is-striped is-hoverable is-fullwidth has-text-justified has-text-centered">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>User Name</th>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Payment Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $env = parse_ini_file('../../.env');
                    $user = $env['DATABASE_USER'];
                    $pass = $env['DATABASE_PASSWORD'];
                    $db = $env['DATABASE'];

                    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

                    $sql = "SELECT 
                                prodpaymentstatus.userID AS user_id, 
                                user.userFName AS user_name, 
                                prodpaymentstatus.prodID AS product_id, 
                                products.prodInfo AS product_info, 
                                prodpaymentstatus.paymentStatus AS payment_status
                            FROM prodpaymentstatus
                            JOIN user ON prodpaymentstatus.userID = user.userID
                            JOIN products ON prodpaymentstatus.prodID = products.prodID";
                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            // Decode the JSON stored in prodInfo to get prodName
                            $prodInfo = json_decode($row['product_info'], true);
                            $prodName = $prodInfo['ItemName'];
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['user_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['product_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($prodName) . "</td>";
                            echo "<td>";
                            echo "<form method='post' action='subPages/updatepaymentstatus.php'>";
                            echo "<div class='select is-info is-small'>";
                            echo "<select name='payment_status' class='payment-status-dropdown'>";
                            $statuses = ['No Payment', 'Half Paid', 'Fully Paid'];
                            foreach ($statuses as $status) {
                                $selected = ($row['payment_status'] === $status) ? "selected" : "";
                                echo "<option value='" . htmlspecialchars($status) . "' $selected>" . htmlspecialchars($status) . "</option>";
                            }
                            echo "</select>";
                            echo "</div>";
                            echo "<input type='hidden' name='user_id' value='" . htmlspecialchars($row['user_id']) . "'>";
                            echo "<input type='hidden' name='product_id' value='" . htmlspecialchars($row['product_id']) . "'>";
                            echo "<button type='submit' class='button is-info is-small' style='margin-left:10px;'>Update</button>";
                            echo "</form>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No records found.</td></tr>";
                    }
                    $conn->close();

                ?>
            </tbody>
        </table>
    </main>
</body>
</html>