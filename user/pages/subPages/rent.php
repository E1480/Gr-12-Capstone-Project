

<?php

$env = parse_ini_file('../../../.env');
    

$user = $env['DATABASE_USER'];
$pass = $env['DATABASE_PASSWORD'];
$db = $env['DATABASE'];

$conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/index.css">

    <style>
        .rent_item_img{
            width: 25vw;
            height: auto;
        }
    </style>
</head>
<body>

<main>
    <div class="content">
        <div class="card" style="padding: 10px;">
            <form action="./rent.php" method="POST" enctype="multipart/form-data">
                <input type="text" value="<?php echo @$_GET['ID']; echo @$_POST['ID'] ?>" name="ID" hidden>
            <div class="columns">
                <!-- Image Column -->
                <div class="column is-half">
                    <?php
                        if (isset($_POST['ID'])){
                            $sql = "SELECT prodInfo FROM products WHERE prodID =" . $_POST["ID"];
                        }else {
                            $sql = "SELECT prodInfo FROM products WHERE prodID =" . $_GET["ID"];
                        }
                        $res = $conn->query($sql);

                        if ($res->num_rows > 0){
                            while($row = $res->fetch_assoc()){
                                $prodOBJ = json_decode($row['prodInfo'], true);

                                echo "<img src='../". $prodOBJ['ItemImg'] . "' class='rent_item_img'>";
                            }
                        }
                    ?> 
                </div>
                <!-- User Area Column -->
                <div class="column is-half">

                    <div class="columns">
                        <div class="column is-half">
                            <div class="field">
                                    <label for="DatePicker" class="label">Pickup:</label>
                                    <div class="control">
                                        <input type="date" name="DatePicker" class="input" id="DatePicker" required>
                                    </div>
                            </div>
                        </div>
                        <div class="column is-half">
                            <div class="field">
                                <label for="return" class="label">Return:</label>
                                    <div class="control">
                                        <input type="date" name="return" class="input" id="return" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Total Days just to not get confused. -->
                        <div class="field">
                            <label for="TotalDays" class="label">Total Day/s:</label>
                            <div class="control">
                                <input type="text" name="TotalDays" class="input" id="TotalDays" disabled>
                            </div>
                        </div>
                        <div class="columns">
                            <div class="column is-half has-text-centered">
                        <div class="field">
                            <div class="control">
                                <input type="submit" value="Submit" class="button is-primary is-fullwidth" style="max-width:500px; margin: 0 auto; display: block;">
                            </div>
                        </div>
                    </div>
                    <div class="column is-half has-text-centered">
                        <div class="field">
                            <div class="control">
                                <a onclick='top.window.location.href="../../?page=Cart";' class="button is-fullwidth" style="max-width:500px; margin: 0 auto; display: block;">Back</a>
                            </div>
                        </div>
                    </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
</body>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const datePicker = document.getElementById('DatePicker');
        const returnPicker = document.getElementById('return');
        const totalDaysInput = document.getElementById('TotalDays');
        const dates = ["Day/s", "Week/s", "Mont/s", "Year/s"];

        datePicker.addEventListener('change', function() {
            const pickupDate = new Date(datePicker.value);
            const returnDate = new Date(returnPicker.value);
            if (returnDate < pickupDate) {
                alert("Return date cannot be earlier than pickup date.");
                returnPicker.value = '';
                totalDaysInput.value = '';
            } else {
                updateTotalDays(pickupDate, returnDate, totalDaysInput);
            }
        });

        returnPicker.addEventListener('change', function() {
            const pickupDate = new Date(datePicker.value);
            const returnDate = new Date(returnPicker.value);
            if (returnDate < pickupDate) {
                alert("Return date cannot be earlier than pickup date.");
                returnPicker.value = '';
                totalDaysInput.value = '';
            } else {
                updateTotalDays(pickupDate, returnDate, totalDaysInput);
            }
        });

       
    });

    function updateTotalDays(pickupDate, returnDate, totalDaysInput) {
        // const pickupDate = new Date(datePicker.value);
        const timeDiff = returnDate - pickupDate;
        const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));
        if (daysDiff === 1) {
            totalDaysInput.value = `${daysDiff} Day`;
        } else if (daysDiff >= 365) {
            const years = Math.floor(daysDiff / 365);
            const remainingDays = daysDiff % 365;
            totalDaysInput.value = `${years} Year${years >= 1 ? '' : 's'} and ${remainingDays} Day${remainingDays === 1 ? '' : 's'}`;
        } else if (daysDiff >= 30) {
            const months = Math.floor(daysDiff / 30);
            const remainingDays = daysDiff % 30;
            totalDaysInput.value = `${months} Month${months >= 1 ? '' : 's'} and ${remainingDays} Day${remainingDays === 1 ? '' : 's'}`;
        } else if (daysDiff >= 7) {
            const weeks = Math.floor(daysDiff / 7);
            const remainingDays = daysDiff % 7;
            totalDaysInput.value = `${weeks} Week${weeks >= 1 ? '' : 's'} and ${remainingDays} Day${remainingDays === 1 ? '' : 's'}`;
        } else {
            totalDaysInput.value = `${daysDiff} Day${daysDiff === 1 ? '' : 's'}`;
        }
    };
</script>
</html>

<?php
if (isset($_POST['ID'])){
    $prodID = $_POST['ID'];
    $reservedDate = date('Y-m-d'); // Current date
    $pickupDate = $_POST['DatePicker'];
    $returnDate = $_POST['return'];
    $userInfo = json_decode($_COOKIE['user_info'], true);
    $userID = $userInfo['user_id'];
    $status = "reserved";


    $stmt = $conn->prepare("INSERT INTO `prodout` (`userID`, `prodID`, `reservedDate`, `pickupDate`, `returnDate`, `status`) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $userID, $prodID, $reservedDate, $pickupDate, $returnDate, $status);
    $stmt->execute();
    $stmt->close();

    $sql_update = "SELECT prodInfo FROM `products` WHERE prodID = ". $prodID;
    $res = $conn->query($sql_update);
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $prodInfo = json_decode($row['prodInfo'], true);
        $prodInfo['available'] = '1';
        $updatedInfo = json_encode($prodInfo);
        
        $update_query = "UPDATE products SET prodInfo = ? WHERE prodID = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("si", $updatedInfo, $prodID);
        $stmt->execute();
        $stmt->close();
    }

    $paymentStatus = "No Payment";
    $insertPaymentStatus = $conn->prepare("INSERT INTO prodpaymentstatus (userID, prodID, paymentStatus) VALUES (?, ?, ?)");
    $insertPaymentStatus->bind_param("iis", $userID, $prodID, $paymentStatus);
    $insertPaymentStatus->execute();
    $insertPaymentStatus->close();

    $conn->close();

    echo '<script>top.window.location.href="../../?page=Products";</script>';
}

?>