<?php
session_start();
include "db.php";

if (isset($_POST['add'])) {

    $habit = $_POST['habit'];
    $user_id = $_SESSION['user_id'];

    if (empty($habit)) {
        die("Habit cannot be empty!");
    }

    $sql = "INSERT INTO habits (user_id, habit_name)
            VALUES ('$user_id', '$habit')";

    mysqli_query($conn, $sql);

    header("Location: dashboard.php");
}
?>
