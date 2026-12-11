
<?php
/* Implemented by Hossein Meriem Dalia */
$conn = mysqli_connect("localhost","root","","attendance");
$student_id = $_POST['student_id'];
$present = $_POST['present'];
$sql = "UPDATE student
        SET present='$present'
        WHERE student_id='$student_id'";
if(mysqli_query($conn,$sql))
{
    echo "Attendance saved successfully";
}
else
{
    echo "Database error";
}
?>
