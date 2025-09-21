<?php

    include("../db/db_config.php");
?>
<?php

    $product_name = mysqli_real_escape_string($conn, $_POST['productname']);
    $vendor_id=$_POST['vendorid'];
    $price=$_POST['price'];
    $quantity=$_POST['quantity'];
    if(empty($product_name)||empty($vendor_id)||empty($price)||empty($quantity))
    {
        echo "please fill all fields.";
        exit;
    }

    try{
        $sql="INSERT INTO products(product_name, vendor_id, price, quantity)
        VALUES('$product_name', $vendor_id, $price, $quantity)";
        mysqli_query($conn,$sql);
        echo "<html><body><h2>Product added successfully!</h2></body></html>";
        echo '<a href="../index.html">Go back to Home</a>';
    }
    catch(mysqli_sql_exception)
    {
        echo "Product not added";
    }
    mysqli_close($conn);
?>