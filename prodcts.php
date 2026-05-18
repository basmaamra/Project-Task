<?php
// task 4
$id = $_GET['id'] ?? 1;
$url = "https://fakestoreapi.com/products/{$id}";
$json = file_get_contents($url);
if ($json === false) {
    echo "<h1>Product not found</h1>";
    echo "<a href='products.php'>Back to products</a>";
    exit;
}
$data = json_decode($json, true);
if (!$data) {
    die("Error: Invalid product data.");
}
$product = [
    "name" => $data['title'],
    "price" => $data['price'],
    "description" => $data['description']
];
?>

<h1><?php echo $product['name']; ?></h1>
<p>Price: <?php echo $product['price']; ?> €</p>
<p><?php echo $product['description'] ?? 'No description available.'; ?></p>

<a href="products.php"> < Back to products</a>