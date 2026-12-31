
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration - Hogwarts College</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

<?php include __DIR__ . '/../header.php'; ?>

<section class="register-banner">
    <h1>STUDENT ADMISSION</h1>
    <p>Your Magical Journey Begins Here!</p>
</section>

<section class="register-content">

    <h2>Hogwarts Student Registration Form</h2>

    <form class="register-form" action="/Hogwarts_college/connect.php" method="POST">

        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="Enter your full name" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="Create password" required>
        <label>Confirm Password</label>
        <input type="password" name="cpassword" placeholder="Confirm your password" required>
        <label>Phone Number</label>
        <input type="tel" name="phone" placeholder="Enter your phone number" required>

        <label>Gender</label>

        <div class="radio-group">
            <input type="radio" name="gender" value="Male" required> Male
            <input type="radio" name="gender" value="Female"> Female
            <input type="radio" name="gender" value="Other"> Other
        </div>

        <label>Select Your Hogwarts House</label>

        <div class="radio-group">
            <input type="radio" name="house" value="Gryffindor" required> Gryffindor
            <input type="radio" name="house" value="Slytherin"> Slytherin
            <input type="radio" name="house" value="Ravenclaw"> Ravenclaw
            <input type="radio" name="house" value="Hufflepuff"> Hufflepuff
        </div>

        <label>Choose Your Course</label>

        <select name="course" required>
            <option value="">Select Course</option>
            <option>Defence Against Dark Arts</option>
            <option>Potions</option>
            <option>Charms</option>
            <option>Herbology</option>
            <option>Transfiguration</option>
        </select>

        <label>Address</label>
        <textarea name="address" rows="4" placeholder="Enter your address" required></textarea>
        <button type="submit">SUBMIT APPLICATION</button>
        <button type="reset" class="reset-btn">RESET</button>

    </form>

</section>

<?php include __DIR__ . '/../footer.php'; ?>

</body>
</html>
