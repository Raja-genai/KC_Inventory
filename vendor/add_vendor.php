<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../db/db_config.php");

// Sanitize input
$vendor_name = mysqli_real_escape_string($conn, trim($_POST['vendor_name']));
$contact_info = mysqli_real_escape_string($conn, trim($_POST['contact_info']));
$address = mysqli_real_escape_string($conn, trim($_POST['address']));

// Validation
if (empty($vendor_name) || empty($contact_info) || empty($address)) {
    echo "❌ Please fill all the fields.";
    exit;
}

// Insert query
$sql = "INSERT INTO vendors (vendor_name, contact_info, address)
        VALUES ('$vendor_name', '$contact_info', '$address')";

if (mysqli_query($conn, $sql)) {
    echo "<h3>✅ Vendor added successfully!</h3>";
    echo "<a href='../index.html'>Go Back to Home</a>";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
?>