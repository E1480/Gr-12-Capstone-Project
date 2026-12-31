
<?php   

    $productImg = '';
    $productName = '';
    $productPrice = '';
    $productSize = '';
    $productDescription = '';
    $productTags = '';
    $prodavail = '';

    $env = parse_ini_file('../../../.env');
    $user = $env['DATABASE_USER'];
    $pass = $env['DATABASE_PASSWORD'];
    $db = $env['DATABASE'];
    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

    $sql = "SELECT * FROM products WHERE prodID = " . $_GET['ID'];
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) {
        $product = json_decode($row["prodInfo"], true);

        $productImg = $product["ItemImg"];
        $productName = $product["ItemName"];
        $productPrice = $product["ItemPrice"];
        $productSize = $product["ItemSize"];
        $productDescription = $product["ItemDescription"];
        $productTags = $product['ItemTags'];
        $prodavail = $product['available'];
    }
    $conn->close()
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/modifyProduct.css">
</head>
<body>
<center>

    <div class="content"  style="max-height: 80vh; overflow-y: auto;">
        <form action="./modifyproduct.php?ID=<?php echo $_GET['ID']; ?>" method="POST" enctype="multipart/form-data">
            <div class="columns">
                <div class="column is-half">
                    <div class="box has-text-centered">
                        <h1>ID:<?php echo $_GET['ID'];?></h1>
                    <figure class="image is-4by5">
                            <img src="../<?php echo $productImg; ?>" alt="placeholder" style="object-fit: contain;">
                        </figure>
                    </div>
                </div>
                <div class="column is-half">
                    <div class="box has-text-left">
                        <div class="field">
                            <label for="ItemName" class="label">Name:</label>
                            <div class="control">
                                <input type="text" class="input" name="itemName" value="<?php echo $productName;?>">
                            </div>
                        </div>
                        <div class="field">
                            <label for="ItemPrice" class="label">Price:</label>
                            <div class="control">
                                <input type="number" class="input" name="itemPrice" value="<?php echo $productPrice;?>">
                            </div>
                        </div>
                        <div class="field">
                            <label for="ItemSize" class="label">Size:</label>
                            <div class="control">
                                <input type="text" class="input" name="itemSize" value="<?php echo $productSize;?>">
                            </div>
                        </div>
                        <div class="field">
                            <label for="itemDescription " class="label">Description:</label>
                            <div class="control">
                                <textarea name="itemDescription" id="itemDescription" class="textarea" rows="6"><?php echo $productDescription;?></textarea>
                            </div>
                        </div>
                        <div class="field">
                            <label for="tags" class="label">Tags:</label>
                            <div class="control">
                                <input type="text" class="input" name="itemTags" value="<?php echo $productTags;?>">
                            </div>
                        </div>
                        <div class="field">
                            <label for="availabilty" class="label">Available</label>
                            <div class="control">
                                <input class="input" type="text" name="availabilty" id="availabilty" value="<?php echo $prodavail;?>">
                            </div>
                        </div>
                        <div class="field">
                            <div class="control">
                                <input type="submit" class="button is-primary">
                                <a class="button" onclick="window.top.location.href='../../?page=Products'">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

</center>

</body>
</html>

<?php


if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    // New Json obj
    $item = new stdClass();


    $user = "root";
    $pass = "";
    $db = "patriciastyles";
    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

    $sql = "SELECT * FROM products WHERE prodID = " . $_GET['ID'];
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) {
        $obj = json_decode($row["prodInfo"], true);
        // // Json encode the item
        $item->ItemName = htmlspecialchars($_POST['itemName']);
        $item->ItemPrice = htmlspecialchars($_POST['itemPrice']);
        $item->ItemSize = htmlspecialchars($_POST['itemSize']);
        $item->ItemDescription = htmlspecialchars($_POST['itemDescription']);
        $item->ItemImg = $obj['ItemImg'];
        $item->ItemTags = htmlspecialchars($_POST['itemTags']);
        $item->available = htmlspecialchars($_POST['availabilty']);
        

        // Save the item to a json object
        $objJson = json_encode($item);
        $sql = "UPDATE products SET prodInfo = '" . $objJson . "' WHERE prodID = " . $_GET['ID'];
        if ($conn->query($sql) === TRUE) {
            echo "<script type='text/javascript'>window.top.location.href='../../?page=Products';</script>";
        } else {
            echo "<script type='text/javascript'>alert('Error: " . $sql . "<br>" . $conn->error . "');</script>";
        }
    }
    $conn->close();

}

?>