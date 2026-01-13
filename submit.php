<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $conn->real_escape_string(trim($_POST['name']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $address = $conn->real_escape_string(trim($_POST['address']));

    if (isset($_POST['options']) && is_array($_POST['options'])) {
        $car_options = implode(", ", $_POST['options']);
        $car_options = $conn->real_escape_string($car_options);
    } else {
        $car_options = "";
    }

    if (empty($name) || empty($phone) || empty($email)) {
        header("Location: index.php?status=error&msg=Please fill all required fields");
        exit();
    }

    $sql = "INSERT INTO inquiries (name, phone, email, address, car_options) 
            VALUES ('$name', '$phone', '$email', '$address', '$car_options')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?status=success");
    } else {
        header("Location: index.php?status=error&msg=Database Error");
    }
    
    $conn->close();
} else {
    header("Location: index.php");
    exit();
}
?>