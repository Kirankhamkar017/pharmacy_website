<?php
session_start(); // Start the session to get user info

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in to make a purchase.'); window.location.href='signin.html';</script>";
    exit();
}

// Database connection
$servername = "localhost";
$username = "root"; // your database username
$password = "mysql_password";
$dbname = "user_registration";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the medicine ID and quantity from the POST request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['medicine_id']) && isset($_POST['quantity'])) {
    $medicine_id = $_POST['medicine_id'];
    $quantity = $_POST['quantity'];
    $user_id = $_SESSION['user_id']; // Assuming user ID is stored in the session

    // Fetch the medicine details from the database
    $sql = "SELECT * FROM medicines WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $medicine_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $medicine = $result->fetch_assoc();

    if ($medicine) {
        // Check if enough quantity is available
        if ($medicine['quantity'] >= $quantity) {
            $total_price = $medicine['price'] * $quantity;

            // Update the medicine quantity in the database
            $new_quantity = $medicine['quantity'] - $quantity;
            $update_sql = "UPDATE medicines SET quantity = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ii", $new_quantity, $medicine_id);
            $update_stmt->execute();

            // Insert the purchase record into the purchased_medicines table
            $insert_sql = "INSERT INTO purchased_medicines (user_id, medicine_id, quantity, total_price) VALUES (?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("iiid", $user_id, $medicine_id, $quantity, $total_price);
            $insert_stmt->execute();

            // Success message and redirect to main page
            echo "<script>alert('Purchase successful!'); window.location.href='medi.php';</script>";
        } else {
            // If there's not enough stock
            echo "<script>alert('Sorry, not enough stock available.'); window.location.href='medi.php';</script>";
        }
    } else {
        echo "<script>alert('Medicine not found.'); window.location.href='medi.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='medi.php';</script>";
}

// Close the database connection
$conn->close();
?>
