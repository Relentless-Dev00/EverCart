<?php
session_start();

// Ensure cart session exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    $products_array_ids = array_column($_SESSION['cart'], "product_id");

    if (!in_array($_POST['product_id'], $products_array_ids)) {
        $product_quantity = isset($_POST['product_quantity']) && $_POST['product_quantity'] > 0 ? $_POST['product_quantity'] : 1; // Default to 1 if invalid

        $product_array = [
            'product_id' => $_POST['product_id'],
            'product_name' => $_POST['product_name'],
            'product_price' => $_POST['product_price'],
            'product_image' => $_POST['product_image'],
            'product_quantity' => $product_quantity,
        ];
        $_SESSION['cart'][] = $product_array;
    } else {
        echo '<script>alert("Product already added to cart");</script>';
    }
}

// Handle edit quantity
if (isset($_POST['edit_quantity'])) {
    $product_id = $_POST['product_id'];
    $new_quantity = isset($_POST['product_quantity']) && $_POST['product_quantity'] > 0 ? $_POST['product_quantity'] : 1;

    foreach ($_SESSION['cart'] as $key => $value) {
        if ($value['product_id'] == $product_id) {
            $_SESSION['cart'][$key]['product_quantity'] = $new_quantity;
            break;
        }
    }
    header('Location: cart.php');
    exit();
}

// Handle remove product
if (isset($_POST['remove_product'])) {
    $product_id = $_POST['product_id'];
    foreach ($_SESSION['cart'] as $key => $value) {
        if ($value['product_id'] == $product_id) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
            break;
        }
    }
    header('Location: cart.php');
    exit();
}

// Total calculation
$total = 0;
foreach ($_SESSION['cart'] as $value) {
    $subtotal = $value['product_price'] * $value['product_quantity'];
    $total += $subtotal;
}

$_SESSION['total'] = $total;  // Store total for later use
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
   
<?php include('includes/navbar.php'); ?>
      
<!-- Cart Section -->
    <section class="cart container my-5 py-5">
        <div class="container mt-5">
            <h2 class="font-weight-bold">Your Cart</h2>
            <hr>
        </div>
    
        <?php if (!empty($_SESSION['cart'])) { ?>
            <table class="mt-5 pt-5">
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>

                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $value) {
                    $subtotal = $value['product_price'] * $value['product_quantity'];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="assets/imgs/<?php echo $value['product_image']; ?>"/>
                                <div>
                                    <p><?php echo $value['product_name']; ?></p>
                                    <small>Rs <?php echo $value['product_price']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>"/>
                                <input type="number" name="product_quantity" value="<?php echo $value['product_quantity']; ?>" min="1"/>
                                <input type="submit" name="edit_quantity" class="edit-btn" value="Edit" />
                            </form>
                        </td>
                        <td>Rs <?php echo $subtotal; ?></td>
                        <td>
                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>"/>
                                <input type="submit" name="remove_product" class="remove-btn btn btn-warning" value="Remove"/>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>

            <div class="cart-total">
                <table>
                    <tr>
                        <td>Total</td>
                        <td>Rs <?php echo $total; ?></td>
                    </tr>
                </table>
            </div>

              <div class="checkout-container">
              <form method="POST" action="checkout.php">
              <input type="submit" class="btn checkout-btn" value="Checkout" name="checkout">
              </form>
              </div>
              <?php $_SESSION['total'] = $total; ?>
        <?php } else { ?>
            <p class="text-center mt-5">Your cart is empty.</p>
        <?php } ?>
    </section>


<?php include('includes/footer.php'); ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html> 