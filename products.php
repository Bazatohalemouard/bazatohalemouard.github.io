<?php
include('db.php'); // database connection
session_start();
?>

<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ibicuruzwa - Joda Group Ltd</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f6fa; padding:20px; }
h1 { text-align:center; color:#004aad; }
.products-container { display:flex; flex-wrap:wrap; justify-content:center; gap:20px; margin-top:20px; }
.product-card { background:white; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:250px; padding:15px; text-align:center; }
.product-card img { width:100%; height:200px; object-fit:cover; border-radius:10px; }
.product-card h3 { color:#004aad; margin:10px 0; }
.product-card p { font-size:14px; color:#555; height:50px; overflow:hidden; }
.product-card .price { font-weight:bold; color:#0078ff; margin:10px 0; }
.product-card button { background:#004aad; color:white; border:none; padding:10px 15px; border-radius:5px; cursor:pointer; font-weight:bold; }
.product-card button:hover { background:#0078ff; }
</style>
</head>
<body>

<h1>Ibicuruzwa byacu</h1>
<div class="products-container">
<?php
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo '<div class="product-card">';
        echo '<img src="'.$row['image'].'" alt="'.$row['name'].'">';
        echo '<h3>'.$row['name'].'</h3>';
        echo '<p>'.$row['description'].'</p>';
        echo '<div class="price">RWF'.$row['price'].'</div>';
        echo '<button>Kugura</button>'; // button yo kwishyura bizakurikira
        echo '</div>';
    }
} else {
    echo "<p style='text-align:center;'>Nta bicuruzwa bibonetse.</p>";
}
?>
</div>

</body>
</html>
