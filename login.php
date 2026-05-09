<?php 
    include("database.php"); 
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login From</title>
</head>
<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
        <label for="email">Email: </label>
        <input type="email" name="email" id="email">
        <br><br>
        <label for="password">Password: </label>
        <input type="password" name="password" id="password">
        <br><br>
        <button type="submit">Login</button>
        <br><br>
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </form>
</body>
</html>

<?php
    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);

        $password = $_POST["password"];

        if(empty($email))
        {
            echo "Email cannot be empty <br>";
        }
        else if(empty($password))
        {
            echo "password cannot be empty <br>";
        }
        else
        {
            $sql = "SELECT * FROM user WHERE email = '$email'";

            $result = mysqli_query($conn, $sql);

            $row = mysqli_fetch_assoc($result);

            if(empty($row) || ($email != $row["email"]) || !password_verify($password, $row["password"]))
            {
                echo "Wrong Credentials <br>";
            }
            else
            {   
                $_SESSION["email"] = $email;
                $_SESSION["password"] = $password;
                echo "You are logged in <br>";
                header("Location: home.php");
                exit();
            }
        }

    }

  
?>

<?php mysqli_close($conn); ?>
