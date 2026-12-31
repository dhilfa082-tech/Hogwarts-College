<?php
$a = $_POST["fullname"];
$b = $_POST["dob"];
$c = $_POST["email"];
$d = $_POST["phone"];
$e = $_POST["gender"];
$f = $_POST["house"];
$g = $_POST["course"];
$h = $_POST["address"];
$i = $_POST["password"];
$j = $_POST["cpassword"];

$con = mysqli_connect("localhost", "root", "", "Hogwarts_college");
if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}

$check = mysqli_prepare($con, "SELECT email FROM students WHERE email = ?");
mysqli_stmt_bind_param($check, "s", $c);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {
    echo "<h2>Email Already Exists!</h2>";
    echo "<a href='/Hogwarts_college/register/'>Go Back</a>";
} else if ($i != $j) {
    echo "<h2>Password Mismatch!</h2>";
    echo "<a href='/Hogwarts_college/register/'>Go Back</a>";
} else {
    $password = sha1($i); 

    $sql = mysqli_prepare($con, "INSERT INTO students (fullname, dob, email, phone, gender, house, course, address, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($sql, "sssssssss", $a, $b, $c, $d, $e, $f, $g, $h, $password);

    if (mysqli_stmt_execute($sql)) {
        echo "<h2>Registered Successfully!</h2>";
        echo "<a href='/Hogwarts_college/login/'>Go to Login</a>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
    mysqli_stmt_close($sql);
}

mysqli_stmt_close($check);
mysqli_close($con);
?>
