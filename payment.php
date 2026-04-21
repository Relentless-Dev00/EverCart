<?php
session_start();
include('server/connection.php');

// Check if the user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: checkout.php');
    exit();
}

// Get the total amount
$total = $_SESSION['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://www.paypal.com/sdk/js?client-id=Aa1l7hRlynuFrbUE3O34GOBgSZ6tw1-4Iado5O-Q2-UTiAccwTp4RI_jBfDBIh7ytCVET6zkjDhphv0t&currency=USD"></script>
    <style>
        /* Center the payment title */
        .payment-header {
            text-align: center;
        }

        /* Center the total payment and make it bold */
        .total-payment {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
        }

        /* Center PayPal button container */
        .paypal-button-container {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    
<?php include('includes/navbar.php'); ?>

    <!-- Payment Section -->
    <section class="my-5 py-5">
        <div class="container text-center mt-3 pt-5 payment-header">
            <h2 class="form-weight-bold">Payment</h2>
            <hr class="mx-auto">
        </div>

        <!-- Total Payment -->
        <div class="container total-payment">
            <h4>Total Payment: Rs <?php echo $total; ?></h4>
        </div>

        <!-- PayPal Button Container -->
        <div class="paypal-button-container">
            <div id="paypal-button-container"></div>
        </div>
    </section>

    <script>
        paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '<?php echo $total; ?>', // Use PHP to pass total amount
                            currency_code: 'USD' // Change currency if needed
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    // Redirect to success.php with payment details
                    window.location.href = 'success.php?paymentId=' + details.id + '&PayerID=' + details.payer.payer_id;
                });
            }
        }).render('#paypal-button-container');
    </script>

<?php include('includes/footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html> 