<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/addProduct.css">
</head>
<body>
    <div class="columns is-centered" style="max-height: 80vh; overflow-y: auto;">
        <div class="column is-half">
            <div class="box">
                <form action="addProduct.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add_product">
                    <div class="field">
                        <label class="label" for="name">Name</label>
                        <div class="control">
                            <input class="input" type="text" name="name" id="name" required>
                        </div>
                    </div>
                    
                    <div class="field">
                        <label class="label" for="size">Size</label>
                        <div class="control">
                            <input class="input" type="text" name="size" id="size" required>
                        </div>
                    </div>
                    
                    <div class="field">
                        <label class="label" for="price">Price</label>
                        <div class="control">
                            <input class="input" type="number" name="price" id="price" required>
                        </div>
                    </div>
                    
                    <div class="field">
                        <label class="label" for="description">Description</label>
                        <div class="control">
                            <textarea class="textarea" name="description" id="description" style="height: 25vh;"></textarea>
                        </div>
                    </div>
                    
                    <div class="field">
                        <label class="label" for="tags">Tags</label>
                        <div class="control">
                            <input class="input" type="text" name="tags" id="tags" placeholder="Separate with commas. e.g.: shorts, denim, costume, dress, etc." required>
                        </div>
                    </div>
                    
                    <div class="field">
                        <label class="label" for="itemImg">Upload Image</label>
                        <div class="control">
                            <input class="button" type="file" name="itemImg" id="itemImg" accept="image/jpeg, img/png" onchange="imgAdded()" required>
                        </div>
                    </div>
                    
                    <div class="field is-grouped">
                        <div class="control">
                            <button class="button is-primary" type="submit">Add Product</button>
                        </div>
                        <div class="control">
                            <a href="" class="button is-light" onclick="top.window.location.href='../../?page=Products'">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="column is-half">
            <div class="box has-text-centered">
                <figure class="image is-4by5">
                    <img src="../../../cdn/PlaceHolder.png" alt="placeholder" style="object-fit: contain;">
                </figure>
            </div>
        </div>
    </div>
</body>
<script>
    function imgAdded(){
        var imgPath = URL.createObjectURL(document.getElementById('itemImg').files[0]);
        var imgElement = document.querySelector('.box.has-text-centered img');
        if (!imgElement) {
            imgElement = document.createElement('img');
            document.querySelector('.box.has-text-centered').appendChild(imgElement);
        }
        imgElement.src = imgPath;
        // imgElement.style.cssText = 'max-width: 90vw !important; max-height: 90vh !important; border-radius: 0%; padding: 20px; !important;';
        imgElement.style.cssText = 'object-fit: contain;max-width: 90vw !important; max-height: 90vh !important;';
    }

</script>
</html>

<?php


if ($_SERVER['REQUEST_METHOD'] === 'POST')
{

    // Check if the form was submitted
    $cdn = "../../../cdn/img/";
    $targetFile = $cdn . basename($_FILES["itemImg"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["itemImg"]["tmp_name"]);
    if ($check !== false) {
        echo "<script type='text/javascript'>console.log('File is an image - " . $check["mime"] . ".');</script>";
        $uploadOk = 1;
    } else {
        echo "<script type='text/javascript'>console.log('File is not an image.');</script>";
        $uploadOk = 0;
    }
    
    // Check if already exists
    if (file_exists($targetFile)) {
        echo "<script type='text/javascript'>console.log('Sorry, file already exists.');</script>";
        $uploadOk = 0;
    }
    
    // if everything is ok, try to upload file, Keyword: try.
    if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["itemImg"]["tmp_name"], $targetFile)) {
                echo "<script type='text/javascript'>console.log('The file ". htmlspecialchars( basename( $_FILES["itemImg"]["name"])). " has been uploaded.');</script>";
                
                // Create a new item object
                $item = new stdClass();
                // Json encode the item
                $updatedPath = preg_replace('/^\.\.\//', '', $targetFile);
                $item->ItemName = $_POST['name'];
                $item->ItemPrice = $_POST['price'];
                $item->ItemSize = $_POST['size'];
                $item->ItemDescription = $_POST['description'];
                $item->ItemImg = $updatedPath;
                $item->ItemTags = $_POST['tags'];
                $item->available = 'true';

                // Save the item to a json object
                $itemJson = json_encode($item);

                // Save the item to the database
                $env = parse_ini_file('../../../.env');
                $user = $env['DATABASE_USER'];
                $pass = $env['DATABASE_PASSWORD'];
                $db = $env['DATABASE'];
                $conn = new mysqli("localhost", $user, $pass, $db);

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $stmt = $conn->prepare("INSERT INTO products (prodInfo) VALUES (?)");
                $stmt->bind_param("s", $itemJson);
                if ($stmt->execute()) {
                    echo "<script type='text/javascript'>console.log('New record created successfully');</script>";
                } else {
                    echo "<script type='text/javascript'>console.log('Error: " . $stmt->error . "');</script>";
                }
                $stmt->close();
                $conn->close();

            } else {
                // Error
                echo "<script type='text/javascript'>console.log('Sorry, there was an error uploading your file.');</script>";
            }
        } else {
        // And more Error
        echo "<script type='text/javascript'>console.log('Sorry, your file was not uploaded.');</script>";
        }
    // die().me;
    echo '<script type="text/javascript">top.window.location.href="../../?page=Products";</script>';

}
?>
