<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Joda Group Ltd</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Register Account</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Izina" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Ijambobanga" required><br>
    <button type="submit" name="register">Andikisha</button>
</form>

<?php
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    if($conn->query($sql)){
        echo "Account created! <a href='login.php'>Injira hano</a>";
    } else {
        echo "Error: ".$conn->error;
    }
}
?>
</body>
</html>
