
<?php
// Implemented by: YAHIA LAOUES

$conn = new mysqli("localhost", "root", "", "attendance");

if ($conn->connect_error) {
    die("Database connection failed");
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM user_account WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

// 4. Verify user and password
if ($result->num_rows == 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        // 5. Start session
        session_start();

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'student') {

            header("Location: student.php");

        } elseif ($user['role'] == 'prof') {

            header("Location: professor.php");

        } elseif ($user['role'] == 'admin') {

            header("Location: admin.php");

        }

        exit();

    } else {

        echo "Incorrect password";

    }

} else {

    echo "Username not found";

}

$stmt->close();
$conn->close();

?>
