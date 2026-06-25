<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel= "stylesheet" href="style1.css">
</head>
<body>

<h2>Register</h2>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button name="register">Register</button>
</form>

<?php
if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Validation
    if (empty($name) || empty($email) || empty($pass)) {
        die("All fields are required!");
    }

    // Insert into database
    $sql = "INSERT INTO users (name, email, password)
            VALUES ('$name', '$email', '$pass')";

    if (!mysqli_query($conn, $sql)) {
        die("Error: " . mysqli_error($conn));
    }

    header("Location: login.php");
}
?>

</body>
</html>

 
