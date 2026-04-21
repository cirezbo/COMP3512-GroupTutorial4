<?php

session_start();


//associative array of products and their prices
$products = [
    "Apple" => 1,
    "Banana" => 2,
    "Orange" => 3
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>

<?php

if (
    $_SERVER["REQUEST_METHOD"] === 'GET' &&
    isset($_GET['item']) &&
    isset($products[$_GET['item']])
) {
    $_SESSION['cart'][] = ["name" => $_GET["item"], "price" => $products[$_GET["item"]]];

}



?>

<table border="1">
    <tr>
        <h1>Product</h1>
        
    </tr>
    <tr>
        <td>Apple</td>
        <td>$1</td>
        <td><a href="products.php?item=Apple"> Add to Cart</a></td>
    </tr>
    <tr>
        <td>Banana</td>
        <td>$2</td>
        <td><a href="products.php?item=Banana"> Add to Cart</a></td>
    </tr>
    <tr>
        <td>Orange</td>
        <td>$3</td>
        <td><a href="products.php?item=Orange"> Add to Cart</a></td>
    </tr>

</table>


</br>
 <a href="cart.php">View Cart</a>
</html>