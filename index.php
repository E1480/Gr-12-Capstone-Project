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


    ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="user/css/style.css">
    <style>
        .mainpage {
            border-bottom: 2px solid white;
        }
    </style>
    <title>patricia's Style</title>
</head>
<body>
    <!-- <iframe src="user/pages/login.php" frameborder="0" class="loginPopUp" sandbox="allow-top-navigation allow-scripts allow-forms"<?php echo $showlogin ?>></iframe>

    <nav>
        <div class="left">
            <img src="cdn/logo/logo.jpg" alt="logo" class="logo">
            <h1>Patricia's Style</h1>
        </div>
        <div class="right">
            <ul style="display: flex; justify-content: space-around; align-items: center; gap: 20px; margin: 0; padding: 0; list-style: none;">
                <li class="mainpage"><a href="./">Home</a></li>
                <li class="home.a"><a href="user/?page=Home">Shop</a></li>
                <li class="about.a"><a href="user/?page=About">About</a></li>
                <li class="contact.a"><a href="user/?page=Contact">Contact</a></li>
                <?php
                    if($logged_in == false){
                        echo '<li><a href="?login=true" class="login">Login</a></li>';
                    }else if ($logged_in == true){
                        // Dropdown user menu
                        echo '
                        <li class="dropdown" style="position: relative;">
                            <a href="javascript:void(0)" class="dropbtn">
                                <div class="user-info-profile" style="display: flex; align-items: center;">
                                    <img src="cdn/userPlaceholder.png" alt="User" class="user-avatar" style="height:32px;width:32px;border-radius:50%;vertical-align:middle;margin-right:8px;">
                                    <p style="padding-right: 5px; margin: 0;">' . htmlspecialchars($name, ENT_QUOTES) . '</p><i class="arrow arrow-down"></i>
                                </div>
                            </a>
                            <div class="dropdown-content" style="top: 35px;">
                                <a href="?page=RentalHistory">Rental History</a>';
                        if ($is_admin) {
                            echo '
                                <a href="../admin/index.php" class="admin-panel-btn" style="font-weight: bold;">Admin Panel</a>';
                        }
                        if ($is_seller) {
                            echo '
                                <a href="../seller/" class="seller-dashboard-btn">Dashboard</a>';
                        }
                        echo '
                                <a href="./pages/subPages/logout.php">Logout</a>
                            </div>
                        </li>
                        ';
                    }
                ?>        

            </ul>
        </div>
    </nav>
    
     -->
    <main>
<script>
    window.location.href = './user'
</script>
    </main>
</body>
</html>