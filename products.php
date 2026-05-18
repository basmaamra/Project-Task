
<?php
// Task 3
//I used a different API link
$url = "https://fakestoreapi.com/products";
$json = file_get_contents($url);
if ($json === false) {
    die("Error: Unable to fetch data from API.");
}
$products = json_decode($json, true);

?>
<h1>Our Products</h1>
<ul>
    <?php foreach ($products as $product): ?>
        <li>
           <a href="prodcts.php?id=<?php echo $product['id']; ?>">
                <?php echo $product['title']; ?>
            </a>
            – <?php echo $product['price']; ?> $
        </li>
    <?php endforeach; ?>
</ul>