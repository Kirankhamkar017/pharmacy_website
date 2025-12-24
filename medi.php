<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to signin page
    header("Location: signin.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Website</title>
    <link href="https://fonts.googleapis.com/css2?family=Andika:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-light: #F0F4F8; /* Light grayish-blue for background */
            --color-secondary-light: #004D40; /* Soft teal for accents */
            --color-accent: #009688; /* Strong teal for main elements */
            --color-dark: #004D40; /* Dark teal for text */
        }

        body {
            font-family: 'Andika', Arial, sans-serif;
            background-color: var(--color-light);
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: var(--color-dark);
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            grid-gap: 10px;
        }
        .items {
            background-color: var(--color-accent);
            border: 3px solid var(--color-dark);
            border-radius: 3px;
            padding: 10px;
            text-align: center;
            font-size: 1.2em;
            color: white;
            border-radius: 5px;
        }
        .items img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }
        .price {
            font-size: 1.1em;
            margin: 10px 0;
        }
        .buy-button {
            background-color: var(--color-secondary-light);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 15px;
            cursor: pointer;
            font-size: 1em;
        }
        .buy-button:hover {
            background-color: #0056b3; /* Slightly darker shade for hover effect */
        }
    </style>
</head>
<body>
    <h1>Available Medicines</h1>
    <div class="container">
                <!-- Aspirin Item -->
                <div class="items">
                    <img src="aspirin.jpg" alt="Ibuprofen">
                    <div>Aspirin</div>
                    <div class="price">₹450.00</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="1"> <!-- Aspirin medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
                </div>
                <!-- Ibuprofen Item -->
                <div class="items">
                    <img src="ibuprofen.jpg" alt="Ibuprofen">
                    <div>Ibuprofen</div>
                    <div class="price">₹450.00</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="2"> <!-- Ibuprofen medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
                </div>
        
                <!-- Acetaminophen Item -->
                <div class="items">
                    <img src="acetaminophen.jpg" alt="Acetaminophen">
                    <div>Acetaminophen</div>
                    <div class="price">₹240.50</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="3"> <!-- Acetaminophen medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
                </div>
        
                <!-- Amoxicillin Item -->
                <div class="items">
                    <img src="amoxicillin.jpg" alt="Amoxicillin">
                    <div>Amoxicillin</div>
                    <div class="price">₹600.00</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="4"> <!-- Amoxicillin medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
                </div>
        
                <!-- Lisinopril Item -->
                <div class="items">
                    <img src="lisinopril.jpg" alt="Lisinopril">
                    <div>Lisinopril</div>
                    <div class="price">₹480.00</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="5"> <!-- Lisinopril medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
                </div>
        
                <!-- Metformin Item -->
                <div class="items">
                    <img src="metformin.jpg" alt="Metformin">
                    <div>Metformin</div>
                    <div class="price">₹360.00</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="6"> <!-- Metformin medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
                </div>
        
                <!-- Simvastatin Item -->
                <div class="items">
                    <img src="simvastatin.jpg" alt="Simvastatin">
                    <div>Simvastatin</div>
                    <div class="price">₹300.00</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="7"> <!-- Simvastatin medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
                </div>
        
                <!-- Omeprazole Item -->
                <div class="items">
                    <img src="omeprazole.jpg" alt="Omeprazole">
                    <div>Omeprazole</div>
                    <div class="price">₹480.00</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="8"> <!-- Omeprazole medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
                </div>
        
                <!-- Levothyroxine Item -->
                <div class="items">
                    <img src="levothyroxine.jpg" alt="Levothyroxine">
                    <div>Levothyroxine</div>
                    <div class="price">₹300.00</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="9"> <!-- Levothyroxine medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
                </div>
        
                <!-- Atorvastatin Item -->
                <div class="items">
                    <img src="atorvastatin.jpg" alt="Atorvastatin">
                    <div>Atorvastatin</div>
                    <div class="price">₹546.00</div>
                    <form action="buy_now.php" method="POST">
                        <input type="hidden" name="medicine_id" value="10"> <!-- Atorvastatin medicine ID -->
                        <input type="number" name="quantity" min="1" value="1" required>
                        <button type="submit" class="buy-button">Buy Now</button>
                    </form>
    </div>

    <script>
        function buyMedicine(name, price) {
            if (confirm("Do you want to buy " + name + " for ₹" + price + "?")) {
                window.location.href = "buy_medicine.php?name=" + name + "&price=" + price;
            }
        }
    </script>
</body>
</html>

