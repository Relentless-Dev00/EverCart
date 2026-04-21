<?php
include('server/connection.php');

// Get the product_category from the URL, default to 'all' if not provided
$product_category = isset($_GET['product_category']) ? $_GET['product_category'] : 'all';

// Set the number of products per page
$products_per_page = 12;
$current_page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($current_page - 1) * $products_per_page;

// Modify the query to filter by product_category
if ($product_category == 'shoes') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_category = 'shoes' LIMIT ? OFFSET ?");
} elseif ($product_category == 'clothing') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_category = 'clothing' LIMIT ? OFFSET ?");
} elseif ($product_category == 'watches') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_category = 'watches' LIMIT ? OFFSET ?");
} else {
    $stmt = $conn->prepare("SELECT * FROM products LIMIT ? OFFSET ?");
}

$stmt->bind_param("ii", $products_per_page, $offset);
$stmt->execute();
$products = $stmt->get_result();

// Get the total number of products for pagination
if ($product_category == 'shoes') {
    $total_products_result = $conn->query("SELECT COUNT(*) AS total FROM products WHERE product_category = 'shoes'");
} elseif ($product_category == 'clothing') {
    $total_products_result = $conn->query("SELECT COUNT(*) AS total FROM products WHERE product_category = 'clothing'");
} elseif ($product_category == 'watches') {
    $total_products_result = $conn->query("SELECT COUNT(*) AS total FROM products WHERE product_category = 'watches'");
} else {
    $total_products_result = $conn->query("SELECT COUNT(*) AS total FROM products");
}
$total_products = $total_products_result->fetch_assoc()['total'];
$total_pages = ceil($total_products / $products_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .pagination a {
            color: #000;
        }

        .pagination li:hover a {
            color: #000;
            background-color: #ffc400;
        }
    </style>
</head>
<body>

<?php include('includes/navbar.php'); ?>

<!-- Shop Section -->
<section id="featured" class="my-5 pb-5">
    <div class="container text-center mt-5 py-5">
        <h3>Our Products</h3>
        <hr class="mx-auto">
        <p>Here You Can Check Out All Our Products</p>
    </div>

    <div class="container-fluid">
        <div class="row mx-auto">
            <?php
            if ($products->num_rows > 0) {
                while($row = $products->fetch_assoc()) {
            ?>
                    <div onclick="window.location.href='single_product.php?product_id=<?php echo $row['product_id']; ?>';" class="product text-center col-lg-3 col-md-6 col-sm-12">
                        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']; ?>" />
                        <div class="star">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                        <h4 class="p-price">Rs <?php echo $row['product_price']; ?></h4>
                        <a class="btn buy-btn" href="single_product.php?product_id=<?php echo $row['product_id']; ?>">Buy Now</a>
                    </div>
            <?php 
                }
            } else {
                echo "<p>No products available.</p>";
            }
            ?>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation example">
            <ul class="pagination mt-5">
                <li class="page-item <?php echo $current_page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="shop.php?page=<?php echo $current_page - 1; ?>&product_category=<?php echo $product_category; ?>">Previous</a>
                </li>
                <?php
                for ($i = 1; $i <= $total_pages; $i++) {
                    echo "<li class='page-item'><a class='page-link' href='shop.php?page=$i&product_category=$product_category'>$i</a></li>";
                }
                ?>
                <li class="page-item <?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="shop.php?page=<?php echo $current_page + 1; ?>&product_category=<?php echo $product_category; ?>">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</section>

<?php include('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
