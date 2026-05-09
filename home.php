<?php
    session_start();

    echo "You are Logged In <br>";

    if(isset($_COOKIE["username"]))  echo "Name: ".$_COOKIE["username"]."<br>";
    if(isset($_SESSION["email"])) echo "Email: ".$_SESSION["email"]."<br>";
    if(isset($_SESSION["password"])) echo "Password: ".$_SESSION["password"]."<br>";
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
</head>
<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
        <button type="submit">Logout</button>
    </form>
</body>
</html>

<?php
    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        session_destroy();
        header("Location: login.php");
        exit();
    }
?>