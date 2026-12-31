<?php

if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
    $payment_status = $_POST['payment_status'];

    $env = parse_ini_file('../../../.env');
    $user = $env['DATABASE_USER'];
    $pass = $env['DATABASE_PASSWORD'];
    $db = $env['DATABASE'];

    $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");


    $stmt = $conn->prepare("UPDATE prodpaymentstatus SET paymentStatus = ? WHERE userID = ?");
    $stmt->bind_param("si", $payment_status, $user_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    $redirectUrl = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../paymentStatus.php';
    header('Location: ' . $redirectUrl);

}

?>