<?php

    $pageThemes = [
        'Light' => "icon-light/",
        'Dark' => "icon-dark/",
    ];
    $pageTheme = $pageThemes['Light'];

    $get_filter = @$_GET['filter'];

    // Connect to server
    $env = parse_ini_file('../../.env');
    $user = $env['DATABASE_USER'];
    $pass = $env['DATABASE_PASSWORD'];
    $db = $env['DATABASE'];
    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }
    $showRemovePrompt = 'style="visibility: hidden; z-index: 0;"';
    $showModifyPrompt = 'style="visibility: hidden; z-index: 0;"';
    $showAddUserPrompt = 'style="visibility: hidden; z-index: 0;"';

    $action = '';
    $prodID = '';

    if (isset($_GET['ID']) && isset($_GET['page'])) {
        $prodID = $_GET['ID'];
        $action = $_GET['page'];

        switch ($action) {
            case 'Remove':
                $showRemovePrompt = 'style="visibility: visible; z-index: 1;"';
                break;
            case 'Modify':
                $showModifyPrompt = 'style="visibility: visible; z-index: 1;"';
                break;
            case 'ModifyUser':
                $showAddUserPrompt = 'style="visibility: visible; z-index: 1;"';
                break;
        }
    }

    $filters = [
        'all' => 'all',
        'user' => 'user',
        'admin' => 'admin',
        'seller' => 'seller',
        'walkin' => 'walkin'
    ];

    $filter = $filters[$get_filter] ?? 'all';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/users.css">
</head>
<style>
    th{
        color: white !important;
        background-color: #006dd3 !important;
        
    }

</style>
<body>
<?php include '../top.inc.php'; ?>
<iframe src=<?php echo "subPages/deluser.php?ID=" . $prodID?> frameborder="0" class="userConsent"<?php echo $showRemovePrompt?> sandbox="allow-top-navigation allow-scripts allow-forms"></iframe>
<iframe src=<?php echo "subPages/modifyuser.php?ID=" . $prodID?> frameborder="0" class="userConsent"<?php echo $showModifyPrompt?> sandbox="allow-top-navigation allow-scripts allow-forms"></iframe>
<iframe src=<?php echo "subPages/adduser.php"?> frameborder="0" class="userConsent"<?php echo $showAddUserPrompt?> sandbox="allow-top-navigation allow-scripts allow-forms"></iframe>

<main>
    <!-- <div class="grid is-col-min-15" style="padding-top: 2vh;">
        <h1 class="is-size-1">Users</h1>
        <a href="?page=ModifyUser&ID=" class="button is-info">New +</a>
    </div> -->
    <table class="table is-striped is-hoverable is-fullwidth has-text-justified has-text-centered">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Address</th>
                <th>
                    <div class='dropdown is-hoverable is-right'>
                        <div class='dropdown-trigger'>
                            <button class='has-text-left' aria-haspopup='true' aria-controls='dropdown-menu'>
                                <b>Type | <?php echo $filter?> ▼</b>
                            </button>
                        </div>
                        <div class='dropdown-menu' role='menu'>
                            <div class='dropdown-content'>
                                <a href="?filter=all" class="dropdown-item">All</a>
                                <a href="?filter=admin" class="dropdown-item">Admin</a>
                                <a href="?filter=user" class="dropdown-item">User</a>
                                <a href="?filter=seller" class="dropdown-item">Seller</a>
                                <a href="?filter=walkin" class="dropdown-item">Walk-in</a>
                            </div>
                        </div>
                    </div>
                </th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
           <?php
if (isset($_GET['filter']) && $_GET['filter'] !== '') {
    $filter = $_GET['filter'];
    if ($filter === "all"){
        $sql = "SELECT * FROM user";
        $res = $conn->query($sql);
    }else{
        $sql = "SELECT * FROM user WHERE userType = '". $filter . "'";
        $res = $conn->query($sql);
    }


} else {
    $sql = "SELECT * FROM user";
    $res = $conn->query($sql);
}


// Now check and display the results
if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['userID']) . "</td>
                <td>" . htmlspecialchars($row['userFName']) . "</td>
                <td>" . htmlspecialchars($row['userEmail']) . "</td>
                <td>" . htmlspecialchars($row['userGender']) . "</td>
                <td>" . htmlspecialchars($row['userAddress']) . "</td>
                <td>" . htmlspecialchars($row['userType']) . "</td>
                <td>
                    <div class='dropdown is-hoverable is-right'>
                        <div class='dropdown-trigger'>
                            <button class='button is-small' aria-haspopup='true' aria-controls='dropdown-menu-". htmlspecialchars($row['userID']) . "'>
                                <img src='../../cdn/ellipsis-h-icon.png' alt='Actions' style='height:20px;width:20px;vertical-align:middle;'>
                            </button>
                        </div>
                        <div class='dropdown-menu' id='dropdown-menu-". htmlspecialchars($row['userID']) . "' role='menu'>
                            <div class='dropdown-content'>
                                <a href='?page=Modify&ID=". htmlspecialchars($row['userID']) . "' class='dropdown-item'>
                                    <img src='../../cdn/edit-icon.png' alt='Edit' style='height:20px;width:20px;vertical-align:middle;margin-right:8px;'> Edit
                                </a>
                                <a href='?page=Remove&ID=". htmlspecialchars($row['userID']) . "' class='dropdown-item has-text-danger'>
                                    <img src='../../cdn/delete-icon.png' alt='Delete' style='height:20px;width:20px;vertical-align:middle;margin-right:8px;'> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No records found</td></tr>";
}

            // Close connection
            $conn->close();
            
            ?>
        </tbody>
    </table>
    <a href="?page=ModifyUser&ID=" class="floating-add-btn" title="Add New User">
        <img src="../../cdn/<?php echo $pageTheme;?>/add-icon.png" alt="Add">
    </a>

</main>


</body>
</html>