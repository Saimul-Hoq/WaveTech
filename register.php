<?php 
    include("database.php"); 
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
</head>
<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
        <fieldset>
            <legend>Registration Form</legend>

            <label for="email">Email: </label>
            <input type="email" name="email" id="email">
            <br><br>
            <label for="password">Password: </label>
            <input type="password" name="password" id="password">
            <br><br>
            <label for="username">Username: </label>
            <input type="text" name="username" id="username">
            <br><br>
            <button type="submit">Register</button>

        </fieldset>
    </form>
</body>
</html>

<?php 

    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);

        $password = $_POST["password"];
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if(empty($email) || empty($password) || empty($username))
        {
            echo "Please fillup all the fields <br>";
        }
        else
        {
            $sql = "SELECT * FROM user WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            if(empty($row))
            {
                $sql2 = "INSERT INTO user (email, password, username) VALUES ('$email', '$hash', '$username')";
                mysqli_query($conn, $sql2);
               
                setcookie("username", "$username", time()+86400*7);

                echo "You are registered <br>";

                header("Location: login.php");
                exit();
            }
            else
            {
                echo "This email is already registered <br>";
            }

            
        }
    }

    mysqli_close($conn);
?>