<?php
session_start();

// Check if payment was successful
if (!isset($_GET['paymentId']) || !isset($_GET['PayerID'])) {
    header('Location: index.php'); // Redirect if accessed incorrectly
    exit();
}

// Retrieve payment details (you can store them in the database)
$paymentId = $_GET['paymentId'];
$payerId = $_GET['PayerID'];
$totalAmount = isset($_SESSION['total']) ? $_SESSION['total'] : 'Unknown';

// Clear the cart session after successful payment
unset($_SESSION['cart']);
unset($_SESSION['total']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include('includes/navbar.php'); ?>

    <!-- Success Section -->
    <section id="success" class="my-5 py-5">
        <div class="container text-center">
            <h2 class="text-success">Payment Successful! ✅</h2>
            <p class="lead">Thank you for your purchase.</p>
            <hr class="mx-auto" style="width: 60%;">

            <h3>Transaction Details</h3>
            <p><strong>Payment ID:</strong> <?php echo htmlspecialchars($paymentId); ?></p>
            <p><strong>Total Amount Paid:</strong> Rs <?php echo htmlspecialchars($totalAmount); ?></p>

            <a href="index.php" class="custom-btn mt-4">Return to Home</a>
        </div>
    </section>

<?php include('includes/footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html> 
