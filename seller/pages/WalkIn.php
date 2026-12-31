<?php

$env = parse_ini_file('../../.env');
    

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
    <link rel="stylesheet" href="../css/walkin.css">

</head>
<body>
<?php include '../top.inc.php'; ?>

<main>
    <div class="content">
        <div class="card" style="padding: 10px;">
            <form action="./WalkIn.php" method="POST" enctype="multipart/form-data">
                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label for="FName" class="label">First Name:</label>
                            <div class="control">
                                <input type="text" class="input" name="FName" placeholder="First Name">
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <div class="field">
                            <label for="LName" class="label">Last name</label>
                            <div class="control">
                                <input type="text" class="input" name="LName" placeholder="Last Name">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label for="MI" class="label">Middle Initial</label>
                            <div class="control">
                                <input type="text" class="input" name="MI" placeholder="Middle Initial">
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <div class="feild">
                            <label for="Email" class="label">Email:</label>
                            <div class="control">
                                <input type="text" class="input" name="Email" placeholder="Email@domain.com">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field">
                    <label for="Address" class="label">Address:</label>
                    <div class="control">
                        <input type="text" class="input" name="Address" placeholder="Address">
                    </div>
                </div>
                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label for="gender" class="label">Gender:</label>
                            <div class="control">
                                <div class="select">
                                    <select name="gender" id="gender" class="select">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <label for="Phone" class="labe">Phone #:</label>
                        <div class="control">
                            <input type="tel" name="Phone" class="input" pattern="[0-9]{11}" maxlength="11" placeholder="Enter 11-digit phone number">
                        </div>
                    </div>
                </div>
                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label for="Rent" class="label">Apparrel:</label>
                            <div class="select">
                                <select name="Rent" id="Rent" class="select">
                                    <option value="" disabled selected>Select Apparrel</option>
                                    <?php
                                        $sql = "SELECT * FROM products";
                                        $result = $conn->query($sql);
                                        if ($result->num_rows > 0) {
                                            // output data of each row
                                            while($row = $result->fetch_assoc()) {
                                                $product = json_decode($row["prodInfo"], true);
                                                $prodID = $row["prodID"];
                                                $ItemName = $product['ItemName'];
                                                $available = $product['available'];
                                                if ($available == "true"){
                                                    echo "<option value='{$prodID}'>{$prodID}   |  {$ItemName}</option>";
                                                }
                                            }
                                        } else {
                                            echo "0 results";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <div class="field">
                                <label for="DatePicker" class="label">Pickup:</label>
                                <div class="control">
                                    <input type="date" name="DatePicker" class="input" id="DatePicker" required>
                                </div>
                        </div>
                    </div>
                </div>
                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label for="return" class="label">Return:</label>
                            <div class="control">
                                <input type="date" name="return" class="input" id="return" required>
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <div class="field">
                            <label for="TotalDays" class="label">Total Day/s:</label>
                            <div class="control">
                                <input type="text" name="TotalDays" class="input" id="TotalDays" disabled>
                            </div>
                        </div>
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
                                <a href="./WalkIn.php" class="button is-fullwidth" style="max-width:500px; margin: 0 auto; display: block;">Clear</a>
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
                // alert("Return date cannot be earlier than pickup date.");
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
                // alert("Return date cannot be earlier than pickup date.");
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
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $firstName = $_POST['FName'];
    $lastName = $_POST['LName'];
    $email = $_POST['Email'];
    $password = '';
    $address = $_POST['Address'];
    $middleInitial = $_POST['MI'];
    $gender = $_POST['gender'];
    $phoneNum = $_POST['Phone'];

    
    $emailCheck = "SELECT userEmail FROM user WHERE userEmail = '{$email}'";
    $result = $conn->query($emailCheck);

    // if ($result){
    //     $conn->close();
    //     die(); // because you are worthless.
    // }
    $sql = "INSERT INTO `user`(`userID`, `userFName`, `userLName`, `userMI`, `userEmail`,`userPassword`, `userAddress`, `userGender`, `userPhone`, `userType`) VALUES (NULL,'{$firstName}','{$lastName}','{$middleInitial}','{$email}','{$password}','{$address}','{$gender}',{$phoneNum},'WalkIn')";
    $conn->query($sql);
    $userID = $conn->insert_id; // Get the last inserted userID
    $prodID = $_POST['Rent'];
    $reservedDate = date('Y-m-d'); // Current date
    $pickupDate = $_POST['DatePicker'];
    $returnDate = $_POST['return'];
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

}
?>