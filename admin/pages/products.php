<?php
    $pageThemes = [
        'Light' => "icon-light/",
        'Dark' => "icon-dark/",
    ];
    $pageTheme = $pageThemes['Light'];

    $_Hide = 'style="visibility: hidden;"';
    $_Show = 'style="visibility: visible;z-index:1;"';
    $showRemovePrompt = $_Hide;
    $showModifyPromt = $_Hide;
    $showAddPrompt = $_Hide;


    $action = isset($_GET['page']) ? strtolower($_GET['page']) : '';
    $prodID = isset($_GET['ID']) ? $_GET['ID'] : '';
    
    switch ($action) {
        case 'remove':
            $showRemovePrompt = $_Show;
            break;
        case 'modify':
            $showModifyPromt = $_Show;
            break;
        case 'add':
            $showAddPrompt = $_Show;
            break;
        default:
            break;  
    }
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
    <link rel="stylesheet" href="../css/products.css">
</head>
<style>
    th{
        color: white !important;
        background-color: #006dd3 !important;   
    }
</style>
<body>
<?php include '../top.inc.php'; ?>
    <!-- <iframe src=<?php echo "subPages/deletproduct.php?ID=" . $prodID?> frameborder="0" class="userConsent"<?php echo $showRemovePrompt?> sandbox="allow-top-navigation allow-scripts"></iframe>
    <iframe src=<?php echo "subPages/modifyproduct.php?ID=" . $prodID?> frameborder="0" class="productmodify"<?php echo $showModifyPromt?> sandbox="allow-top-navigation allow-scripts allow-forms"></iframe>
    <iframe src="subPages/addProduct.php" frameborder="0" class="productmodify"<?php echo $showAddPrompt?> sandbox="allow-top-navigation allow-scripts allow-forms"></iframe> -->
    <main>
    <iframe src="<?php echo "subPages/deletproduct.php?ID=" . htmlspecialchars($prodID) ?>" frameborder="0" class="userConsent" <?php echo $showRemovePrompt ?> sandbox="allow-top-navigation allow-scripts"></iframe>
    <iframe src="<?php echo "subPages/modifyproduct.php?ID=" . htmlspecialchars($prodID) ?>" frameborder="0" class="productmodify" <?php echo $showModifyPromt ?> sandbox="allow-top-navigation allow-scripts allow-forms"></iframe>
    <iframe src="subPages/addProduct.php" frameborder="0" class="productmodify" <?php echo $showAddPrompt ?> sandbox="allow-top-navigation allow-scripts allow-forms"></iframe>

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
                    $status = $product['available'];
                    echo "<tr>
                            <td>{$prodID}</td>
                            <td>{$ItemName}</td>
                            <td>{$ItemPrice}</td>";
                    if ($status == "true") {
                        echo "<td>Available</td>";
                    } else {
                        echo "<td>Not Available</td>";
                    }
                    echo "<td>
                                <div class='dropdown is-hoverable is-right'>
                                    <div class='dropdown-trigger'>
                                        <button class='button is-small' aria-haspopup='true' aria-controls='dropdown-menu-". htmlspecialchars($row['prodID'])."'>
                                            <img src='../../cdn/ellipsis-h-icon.png' alt='Actions' style='height:20px;width:20px;vertical-align:middle;'>
                                        </button>
                                    </div>
                                    <div class='dropdown-menu' id='dropdown-menu-". htmlspecialchars($row['prodID']) ."' role='menu'>
                                        <div class='dropdown-content'>
                                            <a href='?page=modify&ID=". htmlspecialchars($row['prodID']). "' class='dropdown-item'>
                                                <img src='../../cdn/edit-icon.png' alt='Edit' style='height:20px;width:20px;vertical-align:middle;margin-right:8px;'> Edit
                                            </a>
                                            <a href='?page=remove&ID=". htmlspecialchars($row['prodID']). "' class='dropdown-item has-text-danger'>
                                                <img src='../../cdn/delete-icon.png' alt='Delete' style='height:20px;width:20px;vertical-align:middle;margin-right:8px;'> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>";
                }
            } else {
                echo "<tr>
                        <td colspan='5'>No products found</td>
                      </tr>";
            }
            $conn->close();
            ?>
            <a href="?page=add&ID=" class="floating-add-btn" title="Add New Product">
                <img src="../../cdn/<?php echo $pageTheme;?>/add-icon.png" alt="Add">
            </a>

        </tbody>
    </main>
</body>
</html>


