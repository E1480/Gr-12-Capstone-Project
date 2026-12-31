<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/index.css">
</head>
<style>
    th{
        color: white !important;
        background-color: #006dd3 !important;   
    }
</style>
<body>
<?php include '../top.inc.php'; ?>
<!-- <hr> -->
<h1 class="is-size-1">Product Out</h1>
<table class="table is-striped is-hoverable is-fullwidth has-text-justified has-text-centered">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>User Name</th>
                    <th>Product ID</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Reserved Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
               

                $env = parse_ini_file('../../.env');
                $user = $env['DATABASE_USER'];
                $pass = $env['DATABASE_PASSWORD'];
                $db = $env['DATABASE'];

                $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

                // Use INNER JOIN to get user and product reservation info, including userID
                $sql = "SELECT 
                            CONCAT(user.userFname, ' ', user.userLName) AS userName, -- Cool
                            user.userID,
                            prodout.prodID,
                            prodout.reservedDate,
                            prodout.pickupDate, 
                            prodout.returnDate, 
                            prodout.status
                        FROM prodout
                        INNER JOIN user ON prodout.userID = user.userID";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['userID']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['userName']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['prodID']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['pickupDate']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['returnDate']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['reservedDate']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No records found</td></tr>";
                }

                // Close connection
                $conn->close();
                ?>
            </tbody>

</body>
</html>