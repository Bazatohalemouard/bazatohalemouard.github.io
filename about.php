<?php include('db.php'); session_start(); ?>
<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ibyerekeye Joda Group Ltd</title>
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

        .about {
            padding: 50px 10%;
            background: white;
            text-align: left;
            line-height: 1.7em;
        }

        .about h2 {
            color: #004aad;
            margin-bottom: 20px;
            text-align: center;
        }

        .about img {
            float: right;
            width: 350px;
            margin-left: 20px;
            border-radius: 10px;
        }

        footer {
            background: #00367d;
            color: white;
            text-align: center;
            padding: 30px 10px;
        }

        footer a {
            color: #ffd700;
            text-decoration: none;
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

<div class="about">
    <h2>Ibyerekeye Joda Group Ltd</h2>
    <img src="uploads/about.jpg" alt="Joda Group Office">
    <p>
        <strong>Joda Group Ltd</strong> ni kompanyi y’u Rwanda ikora mu bucuruzi 
        no gutanga serivisi z’ibikoresho bya <strong>IT & Electronics</strong>. 
        Intego yacu ni ugufasha abakiriya kubona ibikoresho byizewe kandi byiza 
        ku giciro gito, tukabibagezaho aho bari hose mu gihugu.
    </p>
    <p>
        Dufite itsinda ry’abahanga mu ikoranabuhanga bafite ubunararibonye 
        mu gutanga ubufasha bwa tekiniki, gufasha abakiriya guhitamo neza ibikoresho 
        bibakwiranye, no gutanga garanti ku bicuruzwa byose.
    </p>
    <p>
        Twiyemeje gukomeza kuba <em>abizerwa mu rwego rw’ikoranabuhanga</em> 
        kandi dukora dushingiye ku ndangagaciro za:
    </p>
    <ul>
        <li>Ubunyangamugayo</li>
        <li>Ubwiza n’ubunyamwuga</li>
        <li>Serivisi yihuse ku bakiriya</li>
    </ul>
</div>

<footer>
    <p>📞 +250 794 058 252 / 732 723 135 | 📧 <a href="mailto:bazatohalemouard250@gmail.com">bazatohalemouard250@gmail.com</a></p>
    <p>&copy; <?php echo date("Y"); ?> Joda Group Ltd | All Rights Reserved</p>
</footer>

</body>
</html>
