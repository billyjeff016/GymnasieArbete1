<?php

require_once __DIR__ . '/assets/functions.php';

$error = false;
session_start();
print_r($_POST);
if (isset($_POST['submit'])) {
    if (isset($_POST['username'])) {
        /*$username = $_POST['username'];
        $name = $_POST['name'];
        $email = $_POST['email'];*/
        $password = $_POST['password'];
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));

        if (addUser([
            'username' => $username,
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash
        ])) {
            $_SESSION['username'] = $username;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            header("Location: index.php");
            exit();
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }
} else {
    $error = true;
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="script.js"></script>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <section class="login-page">
        <section class="login-box">
            <?php if ($error): ?>
                <p>Något gick fel. Kontrollera uppgifterna och försök igen.</p>
            <?php endif; ?>
            <form method="post" action="">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
                <br><br>
                <label for="name">Namn:</label>
                <input type="text" id="name" name="name" required>
                <br><br>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <br><br>
                <label for="password">Lösenord:</label>
                <input type="password" id="password" name="password" required>
                <br><br>
                <input type="submit" name="submit" value="Sign in">
            </form>
            <a href="login.php">Har du redan ett konto? Logga in här</a>
        </section>
    </section>
</body>

</html>