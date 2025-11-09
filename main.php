<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");  // ✅ FIXED
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Destination 0 km - Home</title>
    <link rel="stylesheet" href="mainstyle.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bungee+Hairline&family=Dancing+Script:wght@400..700&family=Dr+Sugiyama&family=Gloock&family=Handlee&family=IM+Fell+Double+Pica:ital@0;1&family=Kalam:wght@300;400;700&family=Katibeh&family=Luckiest+Guy&family=Monomakh&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
</head>

<body>
    <header>
        <div class="navbar">
            <div class="navleft">Destination 0 km</div>
            <div class="navright">
                <ul>
                    <!-- ✅ FIXED index.php → index.html -->
                    <li><a href="index.html">Home</a></li>
                    <li><a href="aboutus.html">About Us</a></li>
                    <li><a href="contactus.html">Contact Us</a></li>
                    <li><a href="faq.html">Faq</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <main class="main-container">
        <h2>Choose Your Travel Experience</h2>

        <div class="option-grid">
            <div class="option-card" onclick="window.location.href='personalized.html'">
                <img src="images/personalized.jpg" alt="Personalized Travel">
                <a href="personalized.html" class="option-btn">Explore Personalized</a>
            </div>
            <div class="option-card" onclick="window.location.href='india.html'">
                <img src="images/India.jpg" alt="India Travel">
                <a href="india.html" class="option-btn">Explore India</a>
            </div>
            <div class="option-card" onclick="window.location.href='foreign.html'">
                <img src="images/foreign.jpg" alt="Foreign Travel">
                <a href="foreign.html" class="option-btn">Explore Foreign</a>
            </div>
        </div>
    </main>

    <footer class="custom-footer">
        <div class="footer-container">

            <div class="footer-section">
                <h3>Why Choose Us?</h3>
                <ul>
                    <li>✔️ Curated travel plans</li>
                    <li>✔️ Real traveler reviews</li>
                    <li>✔️ Budget-friendly options</li>
                    <li>✔️ Local cultural insights</li>
                    <li>✔️ Experienced support team</li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>What We Provide?</h3>
                <p><strong>Personalized Plans:</strong></p>
                <ul>
                    <li>✔️ Transport & accommodation booking</li>
                </ul>
                <p><strong>Standard Plans:</strong></p>
                <ul>
                    <li>✔️ Transport</li>
                    <li>✔️ Accommodation</li>
                    <li>✔️ Food</li>
                    <li>✔️ Local travel guide</li>
                </ul>
                <p><em>📄 Extra items to carry will be provided in your brochure.</em></p>
            </div>

            <div class="footer-section">
                <h3>Follow Us</h3>
                <ul>
                    <li><a href="#">📸 Instagram</a></li>
                    <li><a href="#">🎥 YouTube</a></li>
                    <li><a href="#">✍️ Blog</a></li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <p>Destination 0 km | Crafted with ❤️ by Hiteshree Chauhan</p>
        </div>
    </footer>
    

</body>

</html>
