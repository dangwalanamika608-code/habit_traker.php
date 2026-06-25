<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>

<div class="container">

    <!-- Top Card -->
    <div class="card">
        <h2>Welcome <?php echo $_SESSION['name']; ?></h2>

        <h3>Add New Habit</h3>
        <form action="add_habit.php" method="post">
            <input type="text" name="habit" placeholder="Enter habit">
            <button name="add">Add</button>
        </form>
    </div>

    <!-- Habit Card -->
    <div class="card">
        <h3>Your Habits</h3>

        <?php
        $sql = "SELECT * FROM habits WHERE user_id='$user_id'";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='habit'>
                    <span>" . $row['habit_name'] . " Streak:  " . $row['streak_count'] . "</span>
                    <a class='done-btn' href='mark_done.php?id=".$row['id']."'>Done</a>
                  </div>";
        }
        ?>

        <br>
        <a href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>
