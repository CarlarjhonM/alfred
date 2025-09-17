<?php
$conn = mysqli_connect("localhost", "root", "", "butod");
if (!$conn) {
    die("Connection Failed!");
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM alfred WHERE email = '$email' AND password = '$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    header("Location: home.html");
    exit();
} else {
    echo "Login Failed";
}

mysqli_close($conn);
?>
