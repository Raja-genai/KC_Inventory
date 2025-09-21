<?php
include '../db/db_config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vendor_id = $_POST['vendor_id'];
    $ocr_text = trim($_POST['ocr_text']);

    // Split by line
    $lines = explode("\n", $ocr_text);
    $inserted = 0;

    foreach ($lines as $line) {
        // Expect: ProductName Price Quantity
        $parts = preg_split('/\s+/', trim($line));
        $count = count($parts);

        if ($count >= 3) {
            $quantity = array_pop($parts);
            $price = array_pop($parts);
            $product_name = implode(' ', $parts);

            if (is_numeric($price) && is_numeric($quantity)) {
                $product_name = mysqli_real_escape_string($conn, $product_name);
                $price = floatval($price);
                $quantity = intval($quantity);

                $query = "INSERT INTO products (product_name, vendor_id, price, quantity)
                          VALUES ('$product_name', '$vendor_id', '$price', '$quantity')";
                
                if (mysqli_query($conn, $query)) {
                    $inserted++;
                }
            }
        }
    }

    echo "<h3>✅ $inserted products added successfully!</h3>";
    echo "<a href='../index.html'>Back to Home</a>";
} else {
    echo "❌ Invalid request method.";
}
?>