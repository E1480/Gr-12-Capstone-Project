<!DOCTYPE html>
<?php
    session_start();

    $pageThemes = [
        'Light' => "icon-light/",
        'Dark' => "icon-dark/",
    ];
    $pageTheme = $pageThemes['Light'];

    $getPage = $_GET['page'] ?? 'Main';
    $pages = [
        'Main' => 'pages/dashboard.php',
        'WalkIn' => 'pages/WalkIn.php',
        'RentedProd' => 'pages/rentedProd.php',
        'Products' => 'pages/products.php',
        'PaymentStatus' => 'pages/paymentStatus.php'
    ];
    
    $frame = $pages[$getPage] ?? 'pages/dashboard.php';
    $activePage = $getPage;
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <title>Seller Dashboard</title>
    <style>
        .left ul li div:hover, .left ul li.<?php echo $activePage; ?>{
            /* background: radial-gradient(circle, #004181 0%,#1e62a6 50%,rgb(79, 140, 201) 100%); */
            background: radial-gradient(circle,  rgb(79, 140, 201) 0%,#1e62a6 50%,#004181 100%);
            
        }   /* this not an error I swear. 🤚 */
        /* .left ul li.<?php echo $activePage; ?>{
            border: 1px solid grey;
            border-radius: 5px;
        } */
    </style>
    
</head>
<body>
    
<div class="left" style="gap: 15%;">
    <div class="logo-container">
        <img src="../cdn/userPlaceholder.png" alt="ProfilePicure" class="Logo">
        <div class="name-container">
            <?php
                $user_name = '';
                if (isset($_COOKIE['user_info'])) {
                    $user_data = json_decode($_COOKIE['user_info'], true);
                    if (isset($user_data['user_name'])) {
                        $user_name = htmlspecialchars($user_data['user_name']);
                    }
                }
            ?>
            <p class="user-name"><?php echo $user_name; ?></p>
            <p class="user-type">Seller</p>
        </div>
    </div>
    <ul>
        <li class="Main">
            <div onclick="window.location.href='?page=Main'" style="cursor:pointer; display: flex; align-items: center;">
            <img src="../cdn/<?php echo $pageTheme; ?>dashboard.icon.png" alt="Dashboard Icon" style="width:30px;height:30px; margin: 0 8px 0 8px;">
            <a href="?page=Main">
                Dashboard
            </a>
            </div>
        </li>
        <li class="Products">
            <div onclick="window.location.href='?page=Products'" style="cursor:pointer; display: flex; align-items: center;">
            <img src="../cdn/<?php echo $pageTheme; ?>products.icon.png" alt="Products Icon" style="width:30px;height:30px; margin: 0 8px 0 8px;">
            <a href="?page=Products">
                Products
            </a>
            </div>
        </li>
        <li class="WalkIn">
            <div onclick="window.location.href='?page=WalkIn'" style="cursor:pointer; display: flex; align-items: center;">
            <img src="../cdn/<?php echo $pageTheme; ?>walkin.icon.png" alt="Walk-In Icon" style="width:30px;height:30px; margin: 0 8px 0 8px;">
            <a href="?page=WalkIn">
                Walk-In
            </a>
            </div>
        </li>
        <li class="PaymentStatus">
            <div onclick="window.location.href='?page=PaymentStatus'" style="cursor:pointer; display: flex; align-items: center;">
            <img src="../cdn/<?php echo $pageTheme; ?>credit-card.icon.png" alt="Users Icon" style="width:30px;height:30px; margin: 0 8px 0 8px;">
            <a href="?page=PaymentStatus">
                Payment
            </a>
            </div>
        </li>
        <!--
        <li class="PaymentStatus">
            <div onclick="window.location.href='?page=PaymentStatus'" style="cursor:pointer; display: flex; align-items: center;">
            <img src="../cdn/<?php echo $pageTheme; ?>payment.icon.png" alt="Payment Status Icon" style="width:30px;height:30px; margin: 0 8px 0 8px;">
            <a href="?page=PaymentStatus">
                Payment Status
            </a>
            </div>
        </li>
        -->
        
    </ul>
<div class="left">
    <ul>
    <li class="Return">
            <div onclick="window.location.href='../user/index.php'" style="cursor:pointer; display: flex; align-items: center;">
            <img src="../cdn/<?php echo $pageTheme; ?>return.icon.png" alt="Return Icon" style="width:30px;height:30px; margin: 0 8px 0 8px;">
            <a href="../user/index.php">
                Return
            </a>
            </div>
        </li>
        <li class="logout">
            <div onclick="window.location.href='../user/Pages/subPages/logout.php'" style="cursor:pointer; display: flex; align-items: center;">
            <img src="../cdn/<?php echo $pageTheme; ?>logout.icon.png" alt="Logout Icon" style="width:30px;height:30px; margin: 0 8px 0 8px;">
            <a href="../user/Pages/subPages/logout.php">
                Logout
            </a>
            </div>
        </li>
    </ul>
</div>
</div>
<main>
    <div class="right">
        <iframe src="<?php echo $frame; ?>" sandbox="allow-top-navigation allow-scripts allow-forms"></iframe>
    </div>
</main>
</body>
</html>
