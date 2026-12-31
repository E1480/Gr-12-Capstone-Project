<!DOCTYPE html>
<html lang="en" class="background-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<style>
    th{
        background-color: #006dd3 !important;   
        color: white !important;
    }
</style>
<body>
<?php include '../top.inc.php'; ?>

    <main>
        <!-- Pending -->
        <h2 class="is-size-2">Pending</h2>
        <table class="table is-striped is-hoverable is-fullwidth has-text-justified has-text-centered">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>User Name</th>
                    <th>Product ID</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php

                
                $DateCheck_late = "is-danger";
                $DateCheck_near = "is-warning";
                $looping = false;

                $CurrentDate = date("Y-m-d");
                $d = strtotime('+5days');   

                $GracePeriod = date("Y-m-d", $d);


                $env = parse_ini_file('../../.env');
                $user = $env['DATABASE_USER'];
                $pass = $env['DATABASE_PASSWORD'];
                $db = $env['DATABASE'];

                $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

                // Use INNER JOIN to get user and product reservation info, including userID
                $sql = "SELECT 
                            CONCAT(user.userFname, ' ', user.userLName) AS userName,
                            user.userID,
                            prodout.prodID, 
                            prodout.pickupDate, 
                            prodout.returnDate, 
                            prodout.status
                        FROM prodout
                        INNER JOIN user ON prodout.userID = user.userID";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    $looping = true;
                    while ($row = $result->fetch_assoc()) {
                        if ($row['status'] != "pickedup"){
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['userID']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['userName']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['prodID']) . "</td>";
                            if ($GracePeriod > $row['pickupDate']){
                                echo "<td class='". $DateCheck_late ."'>" . htmlspecialchars($row['pickupDate']) . "</td>";
                            }else if ($GracePeriod >= $row['pickupDate']){
                                echo "<td class='". $DateCheck_near ."'>" . htmlspecialchars($row['pickupDate']) . "</td>";
                            }else {
                                echo "<td>" . htmlspecialchars($row['pickupDate']) . "</td>";
                            }
                            echo "<td>" . htmlspecialchars($row['returnDate']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                            echo "<td>
                                    <div class='buttons'>
                                    <form action='./subPages/pickedup.php' method='POST' style='display:inline;'>
                                        <input type='number' name='ID' value='". htmlspecialchars($row["userID"]) ."' hidden>
                                        <input type='number' name='prodID' value='". htmlspecialchars($row["prodID"]) ."' hidden>
                                        <button type='submit' name='action' value='picked_up' class='button is-primary'>Picked up</button>
                                    </form>
                                    <form action='./subPages/pickedup.php' method='POST' style='display:inline;'>
                                        <input type='number' name='ID' value='". htmlspecialchars($row["userID"]) ."' hidden>
                                        <input type='number' name='prodID' value='". htmlspecialchars($row["prodID"]) ."' hidden>
                                        <button type='submit' name='action' value='not_picked_up' class='button is-danger'>Did not pick up</button>
                                    </form>
                                    </div>
                                  </td>";
                            echo "</tr>";
                        }else{
                            $looping = false;
                            break;
                        }
                    }
                }
                if ($looping == false){
                    echo "<tr><td colspan='7'>No records found</td></tr>";
                }

                // Close connection
                $conn->close();
                ?>
            </tbody>
        </table>
<hr>
        <!-- Picked up -->
        <h2 class="is-size-2">Picked-Up</h2>
        <table class="table is-striped is-hoverable is-fullwidth has-text-justified has-text-centered">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>User Name</th>
                    <th>Product ID</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php

                    $DateCheck_late = "is-danger";
                    $DateCheck_near = "is-warning";

                    $CurrentDate = date("Y-m-d");
                    $d = strtotime('+5days');   

                    $GracePeriod = date("Y-m-d", $d);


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
                                prodout.pickupDate, 
                                prodout.returnDate, 
                                prodout.status
                            FROM prodout
                            INNER JOIN user ON prodout.userID = user.userID";

                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            if ($row['status'] == "pickedup"){
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['userID']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['userName']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['prodID']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['pickupDate']) . "</td>";
                                if ($GracePeriod > $row['returnDate']){
                                    echo "<td class='". $DateCheck_late ."'>" . htmlspecialchars($row['returnDate']) . "</td>";
                                }else if ($GracePeriod >= $row['returnDate']){
                                    echo "<td class='". $DateCheck_near ."'>" . htmlspecialchars($row['returnDate']) . "</td>";
                                }else {
                                    echo "<td>" . htmlspecialchars($row['returnDate']) . "</td>";
                                }

                                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                                echo "<td>
                                    <form action='./subPages/pickedup.php' method='POST' style='display:inline;'>
                                    <input type='number' name='ID' value='". htmlspecialchars($row["userID"]) ."' hidden>
                                    <input type='number' name='prodID' value='". htmlspecialchars($row["prodID"]) ."' hidden>
                                        <button type='submit' name='action' value='not_picked_up' class='button is-primary'>Returned</button>
                                    </form>
                                </td>";
                                echo "</tr>";
                            
                            }
                        }
                    } else {
                        echo "<tr><td colspan='7'>No records found</td></tr>";
                    }

                    // Close connection
                    $conn->close();
                ?>
            </tbody>
        </table>

    </main>
</body>
</html>


<!-- 
    Reserved pick-up date
    pick-up date 
    scheduled return date

    -->