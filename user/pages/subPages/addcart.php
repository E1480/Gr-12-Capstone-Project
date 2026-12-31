<?php

session_start();


if (isset($_COOKIE['user_info'])) {
    $user_info = $_COOKIE['user_info'];
    $user_info = json_decode($user_info, true);
    $prodID = $_GET['ID'];
    $userID = $user_info['user_id'];


    $env = parse_ini_file('../../../.env');
    $user = $env['DATABASE_USER'];
    $pass = $env['DATABASE_PASSWORD'];
    $db = $env['DATABASE'];
    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

    // Get the user's existing cart using JOIN (if needed for extra user info)
    $sql = "SELECT 
                user.userID,
                usercart.cart 
            FROM usercart
            INNER JOIN user ON usercart.userID = user.userID
            WHERE user.userID = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $result = $stmt->get_result();

    $cart = [];

    if ($row = $result->fetch_assoc()) {
        $decoded = json_decode($row['cart'], true);
        if (is_array($decoded)) {
            $cart = $decoded;
        }
    }

    // Add new product if not already in cart
    if (!in_array($prodID, $cart)) {
        $cart[] = $prodID;
    }

    // Convert back to JSON
    $cartJson = json_encode($cart);

    $sql = "SELECT 1 FROM usercart WHERE userID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // UPDATE existing cart
        $sql = "UPDATE usercart SET cart = ? WHERE userID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $cartJson, $userID);
        $stmt->execute();
    } else {
        // INSERT new cart
        $sql = "INSERT INTO usercart (userID, cart) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $userID, $cartJson);
        $stmt->execute();
    }


    // Error handler below. 
    if (isset($_SERVER['HTTP_REFERER'])) {
        $previousUrl = $_GET['returnUrl'] ?? '/PatriciaStyles/user/?page=View';

        $parsed = parse_url($previousUrl);
        parse_str($parsed['query'] ?? '', $queryParams);

        // Add success flag
        $queryParams['success'] = 'true';
        $newQuery = http_build_query($queryParams);

        // Build final URL
        $finalUrl = $parsed['path'] . '?' . $newQuery;

        // Redirect (from iframe to top window, if needed)
        echo "<script>top.window.location = " . json_encode($finalUrl) . ";</script>";
        exit;
    }
}

// echo "Added to cart!";

// echo "<button onclick='history.back();'>ok</button>";

// echo '<script>top.window.location = history.back();</script>';
exit;

?>
