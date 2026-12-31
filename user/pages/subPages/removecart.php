<?php

session_start();

$env = parse_ini_file('../../../.env');
$user = $env['DATABASE_USER'];
$pass = $env['DATABASE_PASSWORD'];
$db = $env['DATABASE'];
$conn = new mysqli("localhost", $user, $pass, $db);

$userInfo = json_decode($_COOKIE['user_info'], true);

$prodID = $_GET['ID'];
$userID = $userInfo['user_id'];


$sql = "SELECT cart FROM usercart WHERE userID=" . $userID;
$res = $conn->query($sql);

$newCart = [];

while($row = $res->fetch_assoc()) {
    $cartOBJ = json_decode($row['cart'], true);
    for ($i = 0; $i < count($cartOBJ); $i++){
        if ($cartOBJ[$i] == $_GET['ID']){
            continue;
        }else{
            $newCart[] = $cartOBJ[$i];
        }
    }
}

$newcartobj = json_encode($newCart);

$stmt = $conn->prepare("UPDATE usercart SET cart = ? WHERE userID = ?");
$stmt->bind_param("si", $newcartobj, $userID);
$stmt->execute();
$stmt->close();
$conn->close();

echo '<script>top.window.location.href="../../?page=Cart";</script>';




?>