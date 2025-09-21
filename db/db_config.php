<?php
    $db_server="localhost";
    $db_user="root";
    $db_pass="";
    $db_name="kc_inventory";
    $conn=null;
    
    //mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try{
        $conn=mysqli_connect($db_server,$db_user,$db_pass,$db_name);
    }
    catch(mysqli_sql_exception)
    {
        echo "Could not connect";
    }
?>