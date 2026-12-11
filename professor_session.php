

<?php
// Implemented by: FERRAH ABDERRAHIM

session_start();


if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['username']) ||
    !isset($_SESSION['role'])) {

  
    header("Location: login.php");
    exit();
}


if ($_SESSION['role'] != 'prof') {

  
    header("Location: student.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Professor Session</title>
</head>
<body>

    <h1>Welcome Professor</h1>

    <p>
        Hello <?php echo htmlspecialchars($_SESSION['username']); ?>
    </p>

    <p>You can manage the attendance session !</p>

</body>
</html>
