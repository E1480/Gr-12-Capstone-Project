<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/addUser.css">
</head>
<body>

<main>
    <div class="content">
        <h1 class="is-size-1">Add User</h1>
        <div class="card" style="padding: 10px;">
            <form action="./adduser.php" method="POST" enctype="multipart/form-data">
                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label for="FName" class="label">First Name:</label>
                            <div class="control">
                                <input type="text" class="input" name="FName" placeholder="First Name">
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <div class="field">
                            <label for="LName" class="label">Last name</label>
                            <div class="control">
                                <input type="text" class="input" name="LName" placeholder="Last Name">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label for="MI" class="label">Middle Initial</label>
                            <div class="control">
                                <input type="text" class="input" name="MI" placeholder="Middle Initial">
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <div class="feild">
                            <label for="Email" class="label">Email:</label>
                            <div class="control">
                                <input type="text" class="input" name="Email" placeholder="Email@domain.com">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field">
                    <label for="Address" class="label">Address:</label>
                    <div class="control">
                        <input type="text" class="input" name="Address" placeholder="Address">
                    </div>
                </div>
                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label for="gender" class="label">Gender:</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="gender" id="gender" class="select">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <label for="Phone" class="label">Phone #:</label>
                        <div class="control">
                            <input name="Phone" type="tel" class="input" pattern="[0-9]{11}" maxlength="11" placeholder="Enter 11-digit phone number">
                        </div>
                    </div>
                </div>
                <div class="column">
                    <label class="label" for="UserType">User Type:</label>
                    <div class="control">
                        <div class="select is-fullwidth">
                            <select name="UserType" id="UserType" class="select">
                                <option value="User">User</option>
                                <option value="Walk-in">Walk-in</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <input type="submit" value="Submit" class="button is-primary is-fullwidth">
                        </div>
                    </div>
                    <div class="column is-half">
                        <a href="" onclick='top.window.location.href="../../?page=Users";' class="button is-fullwidth">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>

<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $env = parse_ini_file('../../../.env');

        $user = $env['DATABASE_USER'];
        $pass = $env['DATABASE_PASSWORD'];
        $db = $env['DATABASE'];

        $conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");


        $FName = $_POST['FName'];
        $LName = $_POST['LName'];
        $MI = $_POST['MI'];
        $Email = $_POST['Email'];
        $Address = $_POST['Address'];
        $gender = $_POST['gender'];
        $Phone = $_POST['Phone'];
        $UserType = $_POST['UserType'];

        // Insert data using a normal query
        $sql = "INSERT INTO user (FName, LName, MI, Email, Address, gender, Phone, UserType) 
            VALUES ('$FName', '$LName', '$MI', '$Email', '$Address', '$gender', $Phone, '$UserType')";

        // Execute the query
        if ($conn->query($sql) === TRUE) {
            echo "<script>top.window.location.href='../../?page=Users';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $conn->close();

    }

?>