<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/contact.css">
</head>
<body>

<main>

    <div class="card">

        <div class="Phone">
            <img src="../../cdn/telephone-handset-blue-icon.png" alt="">
            <h3>Phone</h3>
            <p>+6391854279142</p>
        </div>

    </div>

    <div class="card from">
        <h1 style="font-size: 2.5rem;">Contact Us</h1>
        <p style="font-size: 1.5rem">Any question or remarks? Just write us a message us!</p><br>
        <form action="./contact.php" method="post">
                <!-- <div>
                    <label for="email">Email:</label>
                    <label for="name">Name:</label>
                    <input type="email" name="email" id="email" placeholder="Enter a valid Email">
                    <input type="text" name="name" id="name" placeholder="Enter your name">
                </div> -->
            <label for="subject">Subject:</label>
            <input type="text" name="subject" id="subject">
            <label for="message">Message:</label>
            <textarea name="message" id="message" cols="30" rows="10"></textarea>
            <input type="submit" value="Submit" class="submitbtn">
        </form>
    </div>

    <div class="card">

        <div class="Location">
            <img src="../../cdn/location-icon-2955-thumb.png" alt="">
            <h3>Our Location</h3>
            <p>Location</p>
        </div>
    </div>

    </main>
    <iframe src="bottom.html" frameborder="0"></iframe>
</body>
</html>
<?php

    if (isset($_POST['submit'])) {

        $name = $_POST['name'];
        $email = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];

    }

?>