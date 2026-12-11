
<?php

$conn = new mysqli("localhost", "root", "", "attendance");

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed"]));
}

$total = $conn->query(
    "SELECT COUNT(*) AS c FROM user_account"
)->fetch_assoc()["c"];

$students = $conn->query(
    "SELECT COUNT(*) AS c FROM user_account WHERE role='student'"
)->fetch_assoc()["c"];

$professors = $conn->query(
    "SELECT COUNT(*) AS c FROM user_account WHERE role='prof'"
)->fetch_assoc()["c"];

header("Content-Type: application/json");

echo json_encode([
    "total" => $total,
    "students" => $students,
    "professors" => $professors
]);

$conn->close();

?>

