<?php
$env = parse_ini_file('../../.env');
$user = $env['DATABASE_USER'];
$pass = $env['DATABASE_PASSWORD'];
$db = $env['DATABASE'];
$conn = new mysqli("localhost", $user, $pass, $db) or die("Unable to connect");

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Patricia's Styles</title>
</head>
<body style="overflow-x: hidden;">
<div class="search">
        <h1>OnRentWear</h1>
        <p>Stylish Fashionwear for rent across Bacolod City.</p>
        <!-- <div class="searchArea">
            <input type="text" name="search" id="search" placeholder="Search">
            <button>🔍</button>
        </div> -->
        <div class="quickSearch">
            <ul>
                <li><a href="javascript:void(0);" onclick="top.window.location.href='../index.php?page=Result&keyword=dress';"><b>Dress</b></a></li>
                <li><a href="javascript:void(0);" onclick="top.window.location.href='../index.php?page=Result&keyword=modern';"><b>Modern</b></a></li>
                <li><a href="javascript:void(0);" onclick="top.window.location.href='../index.php?page=Result&keyword=gown';"><b>Gown</b></a></li>
                <li><a href="javascript:void(0);" onclick="top.window.location.href='../index.php?page=Result&keyword=streetwear';"><b>Streetwear</b></a></li>
                <li><a href="javascript:void(0);" onclick="top.window.location.href='../index.php?page=Result&keyword=office';"><b>Office</b></a></li>
            </ul>
        </div>
    </div>
    
    <main class="mainHome">

        <!-- Recommended -->
        <div class="container">
            <h1>Recommended</h1>
            <hr>
            <div class="container">
                <div class="recommend Grid scroll" id="recommend">
                    <?php   
                        while($row = $result->fetch_assoc()) {
                            $product = json_decode($row["prodInfo"], true);
                            
                            echo "<div class='recommend_homeCard homeCard' onclick=\"top.window.location.href='../.?page=View&productID=".$row["prodID"]."'\">";
                            echo "<img src='" . $product["ItemImg"] . "' alt='" . $product["ItemName"] . "' class='itemImg'>";
                            echo "<hr>";
                            echo "<p class='itemName'>" . $product["ItemName"] . "</p>";
                            // echo "<p class='itemDesc'>" . $product["ItemDescription"] . "</p>";
                            echo "</div>";
                        }
                    ?>
                </div>
                <div class="move">
                        <h1 class="next prevent-select" id="next_recommend" onclick="move_next_recommend()"><b class="round">&#8250;</b></h1>
                        <h1 class="previous prevent-select" id="prev_recommend" onclick="move_back_recommend()"><b class="round">&#8249;</b></h1>
                </div>
            </div>

            <!-- Latest -->
            <div class="container">
                <h1>Latest</h1>
                <hr>
                <div class="container">
                    <div class="latest Grid scroll" id="latest">
                        <?php   
                            $sqlr = "SELECT * FROM products ORDER BY prodID DESC";
                            $reverse = $conn->query($sqlr);
                            // // Pulling from the first container class
                            // $result = $conn->query($sql);
                            while($row = $reverse->fetch_assoc()) {
                                $product = json_decode($row["prodInfo"], true);
                                
                                echo "<div class='latest_homeCard homeCard' onclick=\"top.window.location.href='../.?page=View&productID=".$row["prodID"]."'\">";
                                echo "<img src='" . $product["ItemImg"] . "' alt='" . $product["ItemName"] . "' class='itemImg'>";
                                echo "<hr>";
                                echo "<p class='itemName'>" . $product["ItemName"] . "</p>";
                                // echo "<p class='itemDesc'>" . $product["ItemDescription"] . "</p>";
                                echo "</div>";
                            }
                        ?>
                    </div>
                    <div class="move">
                        <h1 class="next prevent-select" id="next_latest" onclick="move_next_latest()"><b class="round">&#8250;</b></h1>
                        <h1 class="previous prevent-select" id="prev_latest" onclick="move_back_latest()"><b class="round">&#8249;</b></h1>
                    </div>
                </div>
            </div>
            <br>
            <div class="All fixed-grid">
                <h1>All products</h1>
                <hr>
                <div class="grid">
                    <div class="cell" style="display:flex; flex-wrap:wrap; justify-content: space-around">
                    <?php   
                            // Pulling from the first container class
                            $result = $conn->query($sql);
                            while($row = $result->fetch_assoc()) {
                                $product = json_decode($row["prodInfo"], true);
                                
                                echo "<div class='latest_homeCard homeCard' onclick=\"top.window.location.href='../.?page=View&productID=".$row["prodID"]."'\">";
                                echo "<img src='" . $product["ItemImg"] . "' alt='" . $product["ItemName"] . "' class='itemImg'>";
                                echo "<hr>";
                                echo "<p class='itemName'>" . $product["ItemName"] . "</p>";
                                // echo "<p class='itemDesc'>" . $product["ItemDescription"] . "</p>";
                                echo "</div>";
                            }
                            $conn->close()
                    ?>
                    </div>

                </div>
            </div>
        <br>
        <iframe src="bottom.html" frameborder="0" class="bottomFrame"></iframe>
    </main>
    <br>

    <script>


        function move_back_recommend(){
            const recommend = document.getElementById("recommend");
            const prevBtn = document.getElementById("prev_recommend");
            move_backward(recommend, prevBtn, "recommend_homeCard");
        }
        
        function move_next_recommend(){
            const recommend = document.getElementById("recommend");
            const nextBtn = document.getElementById("next_recommend");
            move_forward(recommend, nextBtn, "recommend_homeCard");
        }   
        
        function move_back_latest(){
            const latest = document.getElementById("latest");
            const prevBtn = document.getElementById("prev_latest");
            move_backward(latest, prevBtn, "latest_homeCard");
        }
        
        function move_next_latest(){
            const latest = document.getElementById("latest");
            const nextBtn = document.getElementById("next_latest");
            move_forward(latest, nextBtn, "latest_homeCard");
        }

        // function move_div(element, buttonElement){
        //     const ElementDiv = document.getElementById(element);
        //     const ElementBtn = document.getElementById(buttonElement);
        //     move(ElementDiv, ElementBtn)
        // }

        function move_forward(DivElement, BttnElement, CardClassName) {
            const cards = DivElement.getElementsByClassName(CardClassName);
            if (cards.length > 0) {
                const card = cards[0];
                const cardWidth = card.offsetWidth + parseInt(getComputedStyle(card).marginRight || 0);
                DivElement.scrollLeft += cardWidth;
            }
            update_nav_buttons(DivElement);
        }
        
        function move_backward(DivElement, BttnElement, CardClassName) {
            const cards = DivElement.getElementsByClassName(CardClassName);
            if (cards.length > 0) {
                const card = cards[0];
                const cardWidth = card.offsetWidth + parseInt(getComputedStyle(card).marginRight || 0);
                DivElement.scrollLeft -= cardWidth;
            }
            update_nav_buttons(DivElement);
        }

        function update_nav_buttons(DivElement) {
            let prevBtn;
            let nextBtn;
            if (DivElement.id === "latest") {
                prevBtn = document.getElementById("prev_latest");
                nextBtn = document.getElementById("next_latest");
            } else if (DivElement.id === "recommend") {
                prevBtn = document.getElementById("prev_recommend");
                nextBtn = document.getElementById("next_recommend");
            } else {
                return;
            }
            // Show both by default
            prevBtn.style.display = "block";
            nextBtn.style.display = "block";
            // Hide prev if at start
            if (DivElement.scrollLeft <= 0) {
                prevBtn.style.display = "none";
            }
            // Hide next if at end
            if (DivElement.scrollLeft + DivElement.clientWidth >= DivElement.scrollWidth - 2) {
                nextBtn.style.display = "none";
            }
        }

        // Initialize button visibility when the page loads
        window.addEventListener('DOMContentLoaded', function() {
            const latest = document.getElementById("latest");
            update_nav_buttons(latest);
        });

        document.getElementById("latest").addEventListener('scroll', function() {
            update_nav_buttons(this);
        });




    </script>
</body>


