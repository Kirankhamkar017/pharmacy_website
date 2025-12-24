<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Query to check if user exists with the provided email
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // User exists, now verify the password
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Correct password, set session variables and redirect
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
            echo "<script>
                    alert('Welcome to our pharmacy!');
                    window.location.href = 'home.html';
                  </script>";
        } else {
            // Incorrect password
            echo "<script>
                    alert('Incorrect password, please try again!');
                    window.location.href = 'signin.html';
                  </script>";
        }
    } else {
        // User not found
        echo "<script>
                alert('User not found, please register!');
                window.location.href = 'signin.html';
              </script>";
    }

    $conn->close();
}
?>
