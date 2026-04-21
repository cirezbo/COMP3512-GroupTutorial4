<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
</head>
<body>
    <h1>Your Cart</h1>
<?php

if(empty($_SESSION['cart'])) {

    echo "Your cart is empty";

} else {

    echo "<table border='1'>";
    echo "<tr><th>Name</th><th>Price</th></tr>";

    foreach ($_SESSION['cart'] as $cartItem) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($cartItem['name']) . "</td>";
        echo "<td>$" . htmlspecialchars($cartItem['price']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}


if (isset($_GET['clear'])) { //added clear button cause the cart never reset
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}
?>


    </br>
    </br>


    <a href="products.php">Continue Shopping</a>

    </br>
    </br>

    <a href="cart.php?clear=1">Clear Cart</a>

</body>
</html>
