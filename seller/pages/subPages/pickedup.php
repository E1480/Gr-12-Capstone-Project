<?php

    $env = parse_ini_file('../../../.env');
    $user = $env['DATABASE_USER'];
    $pass = $env['DATABASE_PASSWORD'];
    $db = $env['DATABASE'];

    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

    if ($_SERVER['REQUEST_METHOD'] == 'POST'){

        if ($_POST["action"] == "picked_up"){
            pickedUp($conn);
        }
        if ($_POST["action"] == "not_picked_up"){
            notPickedUp($conn);
        }
    }



    function pickedUp($conn){



        $sql = "SELECT * FROM products WHERE prodID = " . intval($_POST["prodID"]);
        // echo $_POST["prodID"] . " | " . $_POST["ID"];

        $item = new stdClass();

        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $obj = json_decode($row["prodInfo"], true);
                $item->ItemName = $obj['ItemName'];
                $item->ItemPrice = $obj['ItemPrice'];
                $item->ItemSize = $obj['ItemSize'];
                $item->ItemDescription = $obj['ItemDescription'];
                $item->ItemImg = $obj['ItemImg'];
                $item->ItemTags = $obj['ItemTags'];
                $item->available = "false";

                // Echo all properties for testing
                echo "ItemName: " . htmlspecialchars($item->ItemName) . "<br>";
                echo "ItemPrice: " . htmlspecialchars($item->ItemPrice) . "<br>";
                echo "ItemSize: " . htmlspecialchars($item->ItemSize) . "<br>";
                echo "ItemDescription: " . htmlspecialchars($item->ItemDescription) . "<br>";
                echo "ItemImg: " . htmlspecialchars($item->ItemImg) . "<br>";
                echo "ItemTags: " . htmlspecialchars($item->ItemTags) . "<br>";
                echo "Available: " . htmlspecialchars($item->available) . "<br>";

                $objJson = json_encode($item);
                $sql = "UPDATE products SET prodInfo = '" . $objJson . "' WHERE prodID = " . intval($_POST["prodID"]);
                $conn->query($sql);

            }

        }

        $sql = "UPDATE `prodout` SET `status` = 'pickedup' WHERE `userID` = " . intval($_POST["ID"]);
        $conn->query($sql);
        $conn->close();
        $redirectUrl = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../dashboard.php';
        header('Location: ' . $redirectUrl);
        exit;
    }

    function notPickedUp($conn){
       
        $sql = "SELECT * FROM products WHERE prodID = " . intval($_POST["prodID"]);
        // echo $_POST["prodID"] . " | " . $_POST["ID"];

        $item = new stdClass();

        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $obj = json_decode($row["prodInfo"], true);
                $item->ItemName = $obj['ItemName'];
                $item->ItemPrice = $obj['ItemPrice'];
                $item->ItemSize = $obj['ItemSize'];
                $item->ItemDescription = $obj['ItemDescription'];
                $item->ItemImg = $obj['ItemImg'];
                $item->ItemTags = $obj['ItemTags'];
                $item->available = "true";

                // Echo all properties for testing
                echo "ItemName: " . htmlspecialchars($item->ItemName) . "<br>";
                echo "ItemPrice: " . htmlspecialchars($item->ItemPrice) . "<br>";
                echo "ItemSize: " . htmlspecialchars($item->ItemSize) . "<br>";
                echo "ItemDescription: " . htmlspecialchars($item->ItemDescription) . "<br>";
                echo "ItemImg: " . htmlspecialchars($item->ItemImg) . "<br>";
                echo "ItemTags: " . htmlspecialchars($item->ItemTags) . "<br>";
                echo "Available: " . htmlspecialchars($item->available) . "<br>";

                $objJson = json_encode($item);
                $sql = "UPDATE products SET prodInfo = '" . $objJson . "' WHERE prodID = " . intval($_POST["prodID"]);
                $conn->query($sql);

            }

        }

        $sql = "DELETE FROM `prodout` WHERE `userID` = " . intval($_POST["ID"]);
        $conn->query($sql);
        $sql = "DELETE FROM `prodpaymentstatus` WHERE `userID` = ". intval($_POST["ID"]);
        $conn->query($sql);
        
        $conn->close();
        $redirectUrl = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../dashboard.php';
        header('Location: ' . $redirectUrl);
        exit;
    }

?>
