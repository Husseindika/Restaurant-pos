<?php
session_start();
include "../connectdb.php";
// include("../navbar.php");

if (!isset($_SESSION['username'])) {
    $message = "You must be logged in to rate.";
    $userHasRated = true;
} else {
    $username = $_SESSION['username'];


    $checkQuery = "SELECT * FROM rating WHERE username = '$username'";
    $result = mysqli_query($conn, $checkQuery);
    $userHasRated = (mysqli_num_rows($result) > 0);

    if (isset($_POST['submit_rating'])&&$_POST['stars']>0) {
        $stars = $_POST['stars'];
        $feedback=$_POST['feedback'];
        $insertQuery = "INSERT INTO rating (username, stars,feedback) VALUES ('$username', '$stars','$feedback')";
        if (mysqli_query($conn, $insertQuery)) {
            $message = "Thank you for your rating!";
            $userHasRated = true;
        } else {
            $message = "Error saving rating.";
        }
    }
}


$avgQuery = "SELECT AVG(stars) as avg_rating FROM rating";
$avgResult = mysqli_query($conn, $avgQuery);
$avgRow = mysqli_fetch_assoc($avgResult);
$averageRating = round($avgRow['avg_rating'], 1);
?>

<!-- navbar -->


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Improved Navbar</title>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0e68c;
            /* Softer background color */
        }

        .flexbox {
            z-index: 2;
            display: flex;
            position: sticky;
            width: 100%;
            box-sizing: border-box;
            height: 70px;
            margin-bottom: 50px;
            justify-content: space-between;
            /* Space items evenly */
            align-items: center;
            background-color: #3b2a2a;
            /* Darker background color for the navbar */
            padding: 20px 40px;
            /* Increased padding for a more spacious look */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            /* Enhanced shadow for depth */
            border-radius: 15px;
            /* More rounded corners for a softer look */
            top: 0px;
            z-index: 1;
        }

        .son {
            color: #FFD700;
            /* Gold color for text */
            margin: 0 20px;
            /* Increased margin for better spacing */
            padding: 10px 15px;
            /* Adjusted padding for a more balanced look */
            position: relative;
            cursor: pointer;
            font-size: 20px;
            /* Larger font size for better readability */
            transition: transform 0.3s ease, color 0.3s ease, background-color 0.3s ease;
            /* Smooth transition */
            border-radius: 8px;
            /* Rounded corners for each item */
            display: flex;
            /* Flexbox for icon and text alignment */
            align-items: center;
            /* Center the icon vertically */
        }

        .son:hover ,.homebtn:hover{
            transform: scale(1.1);
            /* Scale up on hover */
            background-color: rgba(255, 215, 0, 0.3);
            /* Light gold background on hover */
            color: #fff;
            /* Change text color to white on hover */
        }

        .son::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -5px;
            /* Adjusted position for better alignment */
            width: 0;
            height: 3px;
            background: #FFD700;
            /* Underline color */
            transition: width 0.3s ease, left 0.3s ease;
            /* Smooth transition */
        }

        .son:hover::after {
            width: 100%;
            /* Full width on hover */
            left: 0;
            /* Move to the left */
        }

        img {
            
            transition: transform 0.3s ease;
            
        }
        .imge {
            height: 90px;
            position: relative;
            top: -15px;
            /* Consistent image height */
            transition: transform 0.3s ease;
            /* Smooth transition for image */
        }

        img:hover {
            transform: scale(1.1);
            /* Scale up image on hover */
        }

        .login {
            display: flex;
            /* Flexbox for icon and text alignment */
            align-items: center;
            /* Center the icon vertically */
        }

        .login a,
        .login p {
            color: #FFD700;
            /* Gold color for the link */
            text-decoration: none;
            /* Remove underline from link */
            transition: color 0.3s ease;
            /* Smooth transition for color */
        }

        .login a:hover,
        p:hover {
            color: #fff;
            /* Change link color to white on hover */
        }

        .login i {
            margin-left: 5px;
            /* Space between text and icon */
            font-size: 20px;
            /* Icon size */
            transition: color 0.3s ease;
            /* Smooth transition for icon color */
        }

        .login a:hover i {
            color: #fff;
            /* Change icon color to white on hover */
        }

        /* Star Animation */
        .star-container {
            position: relative;
            /* Position relative to allow absolute positioning of stars */
            width: 50px;
            /* Match the image width */
            height: 30px;
            /* Match the image height */
        }
        .homebtn{
            left:0;
            background-color: transparent;
            font-size: large;
        }

        
        button p {

            width: 100%;
            height: 100%;
        }

        button {
            /* width: 100%; */
            height: 100%;
            font-size: 20px;
            background-color: transparent;
            border: none;
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

</head>

<body>
    <div class="flexbox">
        <div class="son login">

            <form action="../user.php" method="POST">
                <button class='homebtn' onclick="submit()">
                    <p> HOME <i class="fa-solid fa-house"></i></p>
                    <input type="text" hidden name="category" value="most popular" id="">
            </form>



        </div>
        <div class="son login">
            <a href="../category.php"> CATEGORY </a>
        </div>
        <div class="son login">
            <a href="<?php if (isset($_SESSION["username"])) echo '../card.php'; ?>">
                <i class="fa-solid fa-basket-shopping"></i></a>
        </div>
        <div class="son login">
            <a href='<?php if (isset($_SESSION["username"])) echo "../offers.php";?>'>
                <div class="star-container">
                    <img class="imge" src="../whatsapp/discount1.png" alt="Discount" style='height:60px'>

                </div>
            </a>
        </div>
        <div class="son login">
            <a href="aboutus.php"> About Us </a>
        </div>
        <?php
        if(isset($_SESSION['username'])){
        
        ?>
        <div class="son login">
            <a href="../profile.php"> Profile <i class="fa-solid fa-user"></i></a>
        </div>
        
        <?php
        }else{
        ?>
        <div class="son login">
            <a href="../login.php"> LOGIN <i class="fa-solid fa-right-to-bracket"></i></a>
        </div>
        <?php
        }
        ?>
    </div>
</body>

</html>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | LU RESTO</title>
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="aboutus.css">

</head>

<body>
    <!-- <header>
        <h1>LU RESTO</h1>
    </header> -->

    <section id="about" class="s1">
        <div class="container">
            <h2>About Us</h2>
            <p>Welcome to <b>LU RESTO</b>, where culinary excellence meets warm hospitality. Our story is one of passion, dedication, and a commitment to delivering an exceptional dining experience.</p>
        </div>
    </section>

    <section id="mission" class="s2">
        <div class="container">
            <h2>Our Mission</h2>
            <p>Our journey began in 1986 with a vision to create a haven for food lovers. From farm-fresh ingredients to impeccable service, we strive to make every meal memorable.</p>
        </div>
    </section>

    <h2 style="text-align: center; margin-top: 30px;">Our Restaurant Design</h2>


    <div class="swiper mySwiper" style="z-index: 0;">
        <div class="swiper-wrapper" >
            <div class="swiper-slide"><img src="th.jpg" alt="Restaurant Design 1"></div>
            <div class="swiper-slide"><img src="th (1).jpg" alt="Restaurant Design 2"></div>
            <div class="swiper-slide"><img src="th (2).jpg" alt="Restaurant Design 3"></div>
            <div class="swiper-slide"><img src="th (3).jpg" alt="Restaurant Design 4"></div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <section id="values" class="s3">
        <div class="container">
            <h2>Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <h3>Integrity</h3>
                    <p>We are transparent, honest, and always do the right thing.</p>
                </div>
                <div class="value-card">
                    <h3>Innovation</h3>
                    <p>We challenge ourselves to evolve our restaurant to perfection.</p>
                </div>
                <div class="value-card">
                    <h3>Collaboration</h3>
                    <p>We believe in the power of teamwork and problem-solving.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="team" class="s4">
        <div class="container">
            <h2>Meet Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <img src="daniel.jpg" alt="Daniel Gazale">
                    <h3>Daniel Gazale</h3>
                    <p>CSS Specialist</p>
                </div>
                <div class="team-member">
                    <img src="hsein.jpg" alt="Hussien Dika">
                    <h3>Hussien Dika</h3>
                    <p>PHP Developer</p>
                </div>
                <div class="team-member">
                    <img src="mostafa.jpg" alt="Mostafa Tfaily">
                    <h3>Mostafa Tfaily</h3>
                    <p>Manager</p>
                </div>
                <div class="team-member">
                    <img src="ali.jpg" alt="Ali Ayoub">
                    <h3>Ali Ayoub</h3>
                    <p>Operations Manager</p>
                </div>
                <div class="team-member">
                    <img src="wassem.jpg" alt="Wassem Abo Arab">
                    <h3>Wassem Abo Arab</h3>
                    <p>Logistics Manager</p>
                </div>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            grabCursor: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            },
        });
    </script>

    <section id="rating" class="s4">
        <div class="container">
            <?php if (!$userHasRated) { ?>
                <h2>Rate Our Restaurant</h2>
                <p>We value your feedback! Please rate your experience:</p>

                <div class="rating-star">
                    <span class="star" data-value="1">&#9733;</span>
                    <span class="star" data-value="2">&#9733;</span>
                    <span class="star" data-value="3">&#9733;</span>
                    <span class="star" data-value="4">&#9733;</span>
                    <span class="star" data-value="5">&#9733;</span>
                </div>
                <form action="" method="post" id="ratingForm">
                    <input type="hidden" name="stars" id="selectedStars" required>
                    <textarea name="feedback" placeholder="Write your review..." rows="4"></textarea>
                    <button type="submit" name="submit_rating" id="submitBtn">Submit Rating</button>
                </form>
            <?php } ?>


        </div>
    </section>

    <section id="average-rating" class="s4">
        <div class="container">
            <h2>Overall Rating</h2>

            <p>Average Rating: <strong><?php echo $averageRating; ?></strong> / 5</p>

            <div class="rating-stars">
                <?php
                $fullStars = floor($averageRating);
                $halfStar = ($averageRating - $fullStars >= 0.5) ? 1 : 0;
                $emptyStars = 5 - ($fullStars + $halfStar);


                for ($i = 0; $i < $fullStars; $i++) {
                    echo '<span class="star filled">&#9733;</span>';
                }

                if ($halfStar) {
                    echo '<span class="star half">&#9733;</span>';
                }


                for ($i = 0; $i < $emptyStars; $i++) {
                    echo '<span class="star">&#9733;</span>';
                }
                ?>
            </div>
        </div>
    </section>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const stars = document.querySelectorAll(".star");
            const selectedStarsInput = document.getElementById("selectedStars");
            const submitBtn = document.getElementById("submitBtn");
            const form = document.getElementById("ratingForm");

            stars.forEach(star => {
                star.addEventListener("click", function() {
                    let rating = this.getAttribute("data-value");
                    selectedStarsInput.value = rating;


                    stars.forEach(s => {
                        s.style.color = s.getAttribute("data-value") <= rating ? "gold" : "gray";
                    });
                });
            });


            form.addEventListener("submit", function(event) {
                submitBtn.style.display = "none";
            });
        });
    </script>

    <footer>
        <p>&copy; 2025 LU RESTO. All rights reserved.</p>
    </footer>
</body>

</html>