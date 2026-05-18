
<form method="GET">
    <input type="text" name="q" placeholder="Search products...">
    <button type="submit">Search</button>
</form>
<?php
//Task 5
/*
I created a search form that sends the user input using GET.
 I get all products from the API and then filter them in PHP 
 by checking if the product title contains the search word.
 If matches are found, I display them; if not, I show “No products found.”
*/
$results = [];
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search = strtolower($_GET['q']);
    $url = "https://fakestoreapi.com/products";
    $json = file_get_contents($url);
    $products = json_decode($json, true);
    foreach ($products as $product) {
        if (strpos(strtolower($product['title']), $search) !== false) {
            $results[] = $product;
        }
    }
}
// task 5
if (!empty($results)): ?>
    <h2>Results for "<?php echo htmlspecialchars($_GET['q']); ?>"</h2>
    <ul>
        <?php foreach ($results as $product): ?>
            <li>
                <a href="prodcts.php?id=<?php echo $product['id']; ?>">
                    <?php echo $product['title']; ?>
                </a>
                – <?php echo $product['price']; ?> €
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No products found.</p>
<?php endif; ?>

?>