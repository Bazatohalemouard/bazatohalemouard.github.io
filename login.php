<?php include('db.php'); session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Joda Group Ltd</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Injira muri konti yawe</h2>
<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Ijambobanga" required><br>
    <button type="submit" name="login">Injira</button>
</form>

<?php
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $query->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        header("Location: products.php");
    } else {
        echo "Email cyangwa ijambobanga si byo!";
    }
}
?>

</body>
</html>
