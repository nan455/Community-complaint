<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $house_no = $_POST['house_no'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO users (name, house_no, phone, password, role) VALUES ('$name','$house_no','$phone','$password','resident')";
    if ($conn->query($sql) === TRUE) {
        echo "Registration successful! <a href='login.php'>Login here</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<form method="POST">
  Name: <input type="text" name="name" required><br>
  House No: <input type="text" name="house_no" required><br>
  Phone: <input type="text" name="phone" required><br>
  Password: <input type="password" name="password" required><br>
  <button type="submit">Register</button>
</form>