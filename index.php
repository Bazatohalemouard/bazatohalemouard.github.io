<?php include('db.php'); session_start(); ?>
<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joda Group Ltd - IT & Electronics</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* ===== General Reset ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        /* ===== Header ===== */
        header {
            background: linear-gradient(90deg, #004aad, #0078ff);
            color: white;
            text-align: center;
            padding: 40px 0;
        }

        header h1 {
            font-size: 40px;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        header p {
            font-size: 18px;
            opacity: 0.9;
        }

        /* ===== Navigation ===== */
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

        /* ===== Hero Section ===== */
        .hero {
            background: url('joda.jpg') no-repeat center center/cover;
            height: 450px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .btn {
            background: #ffd700;
            color: black;
            padding: 14px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #ffcc00;
        }

        /* ===== Features Section ===== */
        section {
            padding: 60px 10%;
            background: white;
        }

        h2 {
            text-align: center;
            margin-bottom: 40px;
            color: #004aad;
        }

        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
        }

        .feature {
            background: #f8f9fc;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 25px;
            width: 300px;
            text-align: center;
            transition: 0.3s;
        }

        .feature:hover {
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .feature img {
            width: 80px;
            margin-bottom: 15px;
        }

        /* ===== Footer ===== */
        footer {
            background: #00367d;
            color: white;
            text-align: center;
            padding: 30px 10px;
        }

        footer h3 {
            margin-bottom: 10px;
            color: #ffd700;
        }

        footer p {
            margin-bottom: 8px;
        }

        footer a {
            color: #ffd700;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        .socials img {
            width: 30px;
            margin: 10px;
            filter: brightness(0) invert(1);
        }

        .socials img:hover {
            filter: brightness(0.9) invert(0.9);
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 32px; }
            .hero p { font-size: 16px; }
            .features { flex-direction: column; align-items: center; }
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
    <a href="products.php">Products</a>
    <a href="register.php">Sign Up</a>
    <a href="login.php">Log In</a>
    <a href="payment.php">Payment Procedure</a>
</nav>

<div class="hero">
    <h1>Welcome to Joda Group Ltd</h1>
    <p>Tanga umucyo mu ikoranabuhanga n’ibikoresho byiza bya IT & Electronics</p>
    <a href="products.php" class="btn">Reba Ibicuruzwa</a>
</div>

<section>
    <h2>Kuki Guhitamo Joda Group?</h2>
    <div class="features">
        <div class="feature">
            <img src="macbook.jpg" alt="Quality">
            <h3>Ubwiza Bwizewe</h3>
            <p>Dutanga ibicuruzwa bifite garanti kandi byizewe mu buryo bwose.</p>
        </div>
        <div class="feature">
            <img src="joda.jpg" alt="Delivery">
            <h3>Kohereza Byihuse</h3>
            <p>Tugukorera aho uri hose mu Rwanda kandi byihuse cyane.</p>
        </div>
        <div class="feature">
            <img src="office.jpg.jpeg" alt="Support">
            <h3>Serivisi Nziza</h3>
            <p>Abakozi bacu bahora bahari kugufasha igihe cyose ukeneye ubufasha.</p>
        </div>
    </div>
</section>

<nav>
    <a href="contact.php.php">CONTACT</a><br><br>
    <a href="about.php">ABOUT US</a>
</nav>

<footer>
    <h3>Twandikire</h3>
    <p>📞 Telefoni: <strong>+250 794 058 252 / 732 723 135</strong></p>
    <p>📧 Email: <a href="mailto:bazatohalemouard250@gmail.com">bazatohalemouard250@gmail.com</a></p>
    <div class="socials">
        <a href="https\\:www.facebook.com"><img src="joda.jpg" alt="Facebook"></a>
        <a href="https\\:www.x.com"><img src="uploads/twitter.png" alt="Twitter"></a>
        <a href="https\\:www.instgram.com"><img src="joda.jpg" alt="Instagram"></a>
    </div>
    <p>&copy; <?php echo date("Y"); ?> Joda Group Ltd | All Rights Reserved</p>
</footer>

</body>
</html>
