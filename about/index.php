
<!DOCTYPE html>
<html>
<head>
    <title>About - Hogwarts College</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

<?php include __DIR__ . '/../header.php'; ?>

<section class="about-banner">
    <h1>ABOUT HOGWARTS</h1>
    <p>Discover the Magic Behind Our Legacy</p>
</section>

<section class="about-content">

    <h2>Explore The Magical World</h2>

    <p>
        Welcome to Hogwarts College, a magical place filled
        with knowledge, adventure and unforgettable experiences.
    </p>

    <div class="gallery-row">

        <div class="gallery-box">
            <marquee direction="up" scrollamount="3"
                onmouseover="this.stop();"
                onmouseout="this.start();">
                <img src="../images/hogwarts-1.jpg">
                <img src="../images/hogwarts-1.jpg">
            </marquee>
        </div>

        <div class="gallery-box">
            <marquee direction="down" scrollamount="3"
                onmouseover="this.stop();"
                onmouseout="this.start();">
                <img src="../images/hogwarts-2.jpg">
                <img src="../images/hogwarts-2.jpg">
            </marquee>
        </div>

        <div class="gallery-box">
            <marquee direction="up" scrollamount="3"
                onmouseover="this.stop();"
                onmouseout="this.start();">
                <img src="../images/hogwarts-3.jpg">
                <img src="../images/hogwarts-3.jpg">
            </marquee>
        </div>

    </div>

    <div class="gallery-row">

        <div class="gallery-box">
            <marquee direction="down" scrollamount="3"
                onmouseover="this.stop();
                onmouseout="this.start();">
                <img src="../images/hogwarts-4.jpg">
                <img src="../images/hogwarts-4.jpg">
            </marquee>
        </div>

        <div class="gallery-box">
            <marquee direction="up" scrollamount="3"
                onmouseover="this.stop();"
                onmouseout="this.start();">
                <img src="../images/hogwarts-5.jpg">
                <img src="../images/hogwarts-5.jpg">
            </marquee>
        </div>

        <div class="gallery-box">
            <marquee direction="down" scrollamount="3"
                onmouseover="this.stop();"
                onmouseout="this.start();">
                <img src="../images/hogwarts-6.jpg">
                <img src="../images/hogwarts-6.jpg">
            </marquee>
        </div>

    </div>

</section>

<?php include __DIR__ . '/../footer.php'; ?>

</body>
</html>
