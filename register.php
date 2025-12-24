<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encrypt password

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Registration successful - Display alert and redirect to home.html
        echo "<script>
                alert('Registration successful!');
                window.location.href = 'home.html';
              </script>";
    } else {
        // Error in registration
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
