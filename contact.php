<?php
include('db.php');
session_start();

if(isset($_POST['send'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $to = "bazatohalemouard250@gmail.com";
    $subject = "Ubutumwa bushya bwa website ya Joda Group Ltd";
    $body = "From: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: ".$email;

    if(mail($to, $subject, $body, $headers)){
        $alert = "Ubutumwa bwawe bwoherejwe neza! Tuzagusubiza vuba.";
    } else {
        $alert = "Habaye ikibazo mu kohereza ubutumwa. Gerageza kongera.";
    }
}
?>

<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Twandikire - Joda Group Ltd</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        header {
            background: linear-gradient(90deg, #004aad, #0078ff);
            color: white;
            text-align: center;
            padding: 40px 0;
        }

        nav {
            background: #00367d;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            font-weight: 600;
            transition: 0.3s;
        }

        nav a:hover {
            background: #ffd700;
            color: black;
        }

        .contact {
            background: white;
            padding: 50px 10%;
            text-align: center;
        }

        .contact h2 {
            color: #004aad;
            margin-bottom: 20px;
        }

        form {
            background: #f8f9fc;
            border-radius: 10px;
            padding: 30px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input, textarea {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            background: #004aad;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0078ff;
        }

        footer {
            background: #00367d;
            color: white;
            text-align: center;
            padding: 30px 10px;
        }

        footer a {
            color: #ffd700;
        }

        .alert {
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<header>
    <h1>Joda Group Ltd</h1>
    <p>IT & Electronics Products Supplier</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="products.php">Ibicuruzwa</a>
    <a href="about.php">Ibyerekeye Twebwe</a>
    <a href="contact.php">Twandikire</a>
    <a href="register.php">Iyandikishe</a>
    <a href="login.php">Injira</a>
</nav>

<div class="contact">
    <h2>Twandikire</h2>
    <p>Funga iyi form niba ufite ikibazo, igitekerezo cyangwa ushaka gusobanuza ibicuruzwa byacu.</p>
    <?php if(!empty($alert)) echo "<p class='alert'>$alert</p>"; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Amazina yawe" required>
        <input type="email" name="email" placeholder="Email yawe" required>
        <textarea name="message" rows="5" placeholder="Andika ubutumwa bwawe..." required></textarea>
        <button type="submit" name="send">Ohereza Ubutumwa</button>
    </form>
</div>

<footer>
    <p>📞 +250 794 058 252 / 732 723 135 | 📧 <a href="mailto:bazatohalemouard250@gmail.com">bazatohalemouard250@gmail.com</a></p>
    <p>&copy; <?php echo date("Y"); ?> Joda Group Ltd | All Rights Reserved</p>
</footer>

</body>
</html>
