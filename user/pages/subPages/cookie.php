<?php
session_start();

function get_user($database, $id){
    $stmt = $database->prepare("SELECT * FROM user WHERE userID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user;
}

// Ensure no output before this point
if (isset($_GET['id'])) {
    $userId = $_GET['id'];

    $user = "root";
    $pass = "";
    $db = "patriciastyles";
    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

    // Fetch user from database
    $user = get_user($conn, $userId);

    if ($user['userType'] == "admin" || $user['userType'] == "seller" ){
        $cookieData = json_encode([
            'user_id' => $user['userID'],
            'user_name' => $user['userFName'],
            'user_type' => $user['userType']
        ]);
        setcookie(
            'user_info',
            $cookieData,
            [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'samesite' => 'None',
                'secure' => true
            ]
        );

        // Store user info in session as well
        $_SESSION['user_id'] = $user['userID'];
        $_SESSION['user_name'] = $user['userFName'];
    }

    else if ($user) {
        // Combine user info into one cookie as JSON
        $cookieData = json_encode([
            'user_id' => $user['userID'],
            'user_name' => $user['userFName']
        ]);

        setcookie(
            'user_info',
            $cookieData,
            [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'samesite' => 'None',
                'secure' => true
            ]
        );

        // Store user info in session as well
        $_SESSION['user_id'] = $user['userID'];
        $_SESSION['user_name'] = $user['userFName'];

    }
} else {
    if (isset($_COOKIE['user_info'])) {
        $userInfo = json_decode($_COOKIE['user_info'], true);
        if ($userInfo) {
            $_SESSION['user_id'] = $userInfo['user_id'];
            $_SESSION['user_name'] = $userInfo['user_name'];
        }
    }
}

// Redirect after setting the cookie
echo '<script>top.window.location.href="../../?page=Products";</script>';
exit;
?>