<!DOCTYPE html>
<html lang="en">
<?php

    session_start();

    $user_info = null;
    $is_admin = false;
    $is_seller = false;
    $logged_in = false;
    if (isset($_COOKIE['user_info'])) {
        $user_info = $_COOKIE['user_info'];
        $user_info = json_decode($user_info, true);
        
        if (@$user_info['user_type'] == 'admin'){
            $is_admin = true;
        }

        if (@$user_info['user_type'] == 'seller'){
            $is_seller = true;
        }


        $name = $user_info['user_name'];
        $logged_in = true;
    }

    
    $showlogin = '';
    if (isset($_GET['login']) && $_GET['login'] == 'true') {
        $showlogin = ' style="visibility: visible;"';
    } else {
        $showlogin = ' style="visibility: hidden;"';
    }
    
    //
    //  Useless, used js instead, look at the scropt at the bottom.
    //
    // $success = @$_GET['success'];
    // $cartsuccessPopUp = 'style="visibility: hidden;';
    // if ($success === 'true') {
    //     $cartsuccessPopUp = ' style="visibility: visible;"';
    // } else {
    //     $cartsuccessPopUp = ' style="visibility: hidden;"';
    // }

    $getPage = $_GET['page'] ?? 'Home';
    $pages = [
        'Home' => 'pages/home.php',
        'RentalHistory' => 'pages/rentalhistory.php',
        'About' => 'pages/about.php',
        'Contact' => 'pages/contact.php',
        'View' => 'pages/productitem.php?productID=' . @$_GET["productID"],
        'Result' => 'pages/result.php',
        'Cart' => 'pages/cart.php'
        ];

    //
    // Wtf is this me from the past?
    //
    // Nvm, I found out, This is for the nav buttons' underline.
    //
    $pageClass = [
        'Home' => 'home',
        'RentalHistory' => 'rentalhistory',
        'About' => 'about',
        'Contact' => 'contact',
        'View' => 'view',
        'Result' => 'result',
    ];
    
    $class = $pageClass[$getPage] ?? 'home';
    $frame = $pages[$getPage] ?? 'pages/home.php';
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/x-icon" href="../cdn/logo/fav.ico"></link>
    <link rel="stylesheet" href="css/style.css">    
    <title>Patricia's Style</title>
    <style>
        .right ul li.<?php echo  $class; ?>{
            border-bottom: 2px solid white;
            
            
        }
    </style>
  
</head>
<body class="main">
    <iframe src="pages/login.php" frameborder="0" class="loginPopUp" sandbox="allow-top-navigation allow-scripts allow-forms"<?php echo $showlogin ?> ></iframe>
    <!-- <iframe src="pages/cartsuccess.php" frameborder="0" class="cartsuccessPopUp" sandbox="allow-top-navigation allow-scripts allow-forms" <?php echo $cartsuccessPopUp ?> ></iframe> -->
    <nav>
        <div class="left">
            <img src="../cdn/logo/logo.jpg" alt="logo" class="logo">
            <h1>Patricia's Style</h1>
        </div>
        <div class="searchArea">
            <form action="index.php" method="get">
                <input type="hidden" name="page" value="Result">
                <input type="text" name="keyword" id="search" placeholder="Search..." value="<?php echo htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES); ?>">
                <button type="submit">🔍</button>
            </form>
        </div>
        <div class="right">
            <ul style="display: flex; justify-content: space-around; align-items: center; gap: 20px; margin: 0; padding: 0; list-style: none;">
                <!-- <li class="mainpage.a"> <a href="../">Home</a></li> -->
                <li class="home"><a href="?page=Home">Shop</a></li>
                <li class="about"><a href="?page=About">About</a></li>
                <li class="contact"><a href="?page=Contact">Contact</a></li>
                <?php
                    if($logged_in == false){
                        echo '<li><a href="?login=true" class="login">Login</a></li>';
                    }else if ($logged_in == true){
                        echo '<div class="dropdown is-hoverable is-right">
                        <div class="dropdown-trigger">
                            <button class="has-text-left drop-img" aria-haspopup="true" aria-controls="dropdown-menu">
                                <p class="username-text user-text"><img src="../cdn/userPlaceholder.png" alt="User" class="user-avatar">'. $user_info['user_name'] .'▼</p>
                            </button>
                        </div>
                        <div class="dropdown-menu" role="menu">
                            <div class="dropdown-content">
                            <a href="?page=Cart" class="dropdown-item"> Cart </a>
                            ';
                            if ($is_admin){
                                echo '<a href="../admin/index.php" class="dropdown-item"> Admin Panel </a>';
                            }
                            if ($is_seller){
                                echo '<a href="../seller/index.php" class="dropdown-item"> Seller Panel </a>';
                            }
                            
                            echo '
                            <a href="pages/subPages/logout.php" class="dropdown-item"> Logout </a>
                            </div>
                        </div>
                    </div>';
                    }
                ?>

            </ul>
        </div>
        
    </nav>
    <!-- Find a way to render this without using iframes -->
    <!-- Main iFrame -->
    <iframe src=<?php echo $frame?> frameborder="0" class="mainFrame" sandbox="allow-top-navigation allow-scripts allow-forms allow-popups allow-same-origin"></iframe>
</body>
  
<script>
    const urlParams = new URLSearchParams(window.location.search);
    const Success = urlParams.get('success');
    if (Success != null){
        alert("Item successfully added  to cart!");
    }
</script>
</html>