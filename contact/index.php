
<!DOCTYPE html>
<html>
<head>
    <title>Contact - Hogwarts College</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

<?php include __DIR__ . '/../header.php'; ?>

<section class="contact-banner">
    <h1>CONTACT HOGWARTS</h1>
    <p>We Are Always Happy to Hear From You!</p>
</section>

<section class="contact-content">

    <h2>Get In Touch With Us</h2>

    <div class="contact-details">

        <div class="contact-box">
            <h3>OUR ADDRESS</h3>
            <p>Hogwarts Castle, Scottish Highlands, Scotland</p>
        </div>

        <div class="contact-box">
            <h3>EMAIL ADDRESS</h3>
            <p>info@hogwartscollege.edu</p>
        </div>

        <div class="contact-box">
            <h3>PHONE NUMBER</h3>
            <p>+44 1234 567890</p>
        </div>

        <div class="contact-box">
            <h3>WORKING HOURS</h3>
            <p>Monday - Friday</p>
            <p>9:00 AM - 5:00 PM</p>
        </div>

    </div>

    <h2>Find Our Location</h2>

    <div class="map-container">
        <iframe
            src="https://www.google.com/maps?q=Scottish%20Highlands%20Scotland&output=embed"
            width="100%"
            height="400"
            style="border:0;"
            allowfullscreen=""
            loading="lazy">
        </iframe>
    </div>

</section>

<?php include __DIR__ . '/../footer.php'; ?>

</body>
</html>
