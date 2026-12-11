

<?php

// 1. Start PHP session
session_start();

// 2. Check if user is authenticated
if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['username']) ||
    !isset($_SESSION['role'])) {

    // User is not logged in
    header("Location: login.php");
    exit();
}

// 3. Check user's role
if ($_SESSION['role'] != 'prof') {

    // User is not a professor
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

    <p>You can manage the attendance session.</p>

</body>
</html>
