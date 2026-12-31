<?php

    $Show = 'style="visibility: hidden; z-index: 0;"';


    $user = "root";
    $pass = "";
    $db = "patriciastyles";
    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");
    if (isset($_GET['page']) && $_GET['page'] === 'view' && isset($_GET['ID'])) {
        $ID = htmlspecialchars($_GET['ID'], ENT_QUOTES, 'UTF-8');
        $Show = 'style="visibility: visible; z-index: 100;"';
    } else {
        $Show = 'style="visibility: hidden; z-index: 0;"';
    }

?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/products.css">
</head>

<body><style>
    th{
        color: white !important;
        background-color: #006dd3 !important;   
    }
</style>
<?php include '../top.inc.php'; ?>

<iframe src="./subPages/view.php?page=view&ID=<?php echo $ID;?>" frameborder="0" <?php echo $Show;?> sandbox="allow-top-navigation allow-scripts"></iframe>

    <main>
    <table class="table is-striped is-hoverable is-fullwidth has-text-justified has-text-centered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price (Php)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM products";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $product = json_decode($row["prodInfo"], true);
                    $prodID = $row["prodID"];
                    $ItemName = $product['ItemName'];
                    $ItemPrice = $product['ItemPrice'];
                    $availability = $product['available'];
                    $availa = '';
                    if ($availability === "true") {
                        $availa = "Available";
                        $isAvail = "primary";
                    } else if($availability === "false") {
                        $availa = "Not Available";
                        $isAvail = "danger";

                    } else if($availability === "1"){
                        $availa = "Reserved";
                        $isAvail = "warning";
                    }
                    echo "<tr>
                            <td>{$prodID}</td>
                            <td>{$ItemName}</td>
                            <td>{$ItemPrice}</td>
                            <td><a class='button is-small is-{$isAvail} is-fullwidth' style='z-index: 0;'>{$availa}</a></td>
                            <td>
                                <a href='?page=view&ID={$prodID}' class='button is-small is-primary' style='z-index: 0;'>
                                    <img src='../../cdn/view-icon.png' alt='View' style='height: 20px; vertical-align: middle;'>
                                </a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr>
                        <td colspan='4'>No products found</td>
                      </tr>";
            }
            $conn->close()
            ?>
        </tbody>
    </main>

</body>
</html>


