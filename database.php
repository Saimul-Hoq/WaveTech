<?php 
    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "wavetechdb";
    $conn = "";

    try
    {
        $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
    }
    catch(mysqli_sql_exception)
    {
        echo "Cannot connect to the database <br>";
    }
?>