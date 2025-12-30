<?php
session_start();
include("connect.php");

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];
$query = mysqli_query($conn, "SELECT firstName, lastName FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

$fullName = $user['firstName'] . " " . $user['lastName'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Homepage</title>
</head>
<body>

<script>
    var choice = confirm(
        "Hello <?php echo addslashes($fullName); ?> 🙂\n\n" +
        
    );

    if (choice) {
        window.location.href = "welcome.php";
    }
</script>

</body>
</html>
