<?php
// Database connection
$servername = "localhost";
$username = "root"; // XAMPP default
$password = "";
$dbname = "volkswagen_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Volkswagen Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .product-container {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .product-container img {
            width: 100%;
            border-radius: 10px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ffd700;
            color: #333;
            font-weight: bold;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn:hover {
            background: #ffed4e;
        }
    </style>
</head>
<body>

<h1>Volkswagen Products</h1>
<div class="product-grid">
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "
            <div class='product-container'>
                <img src='{$row['image']}' alt='{$row['name']}'>
                <h2>{$row['name']}</h2>
                <p>₹{$row['price']} Lakh*</p>
                <a href='#' class='btn'>Add to Cart</a>
            </div>
            ";
        }
    } else {
        echo "<p>No products found</p>";
    }
    ?>
</div>

</body>
</html>
