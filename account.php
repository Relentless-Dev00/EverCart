<?php
session_start();
include('server/connection.php');

if (!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit;
}

class Account {
    private $conn;
    private $userId;

    public function __construct($conn, $userId) {
        $this->conn = $conn;
        $this->userId = $userId;
    }

    public function getUserInfo() {
        return [
            'name' => $_SESSION['user_name'] ?? '',
            'email' => $_SESSION['user_email'] ?? ''
        ];
    }

    public function getOrders() {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE user_id = ?");
        $stmt->bind_param('i', $this->userId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function changePassword($newPassword) {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param('si', $hashed, $this->userId);
        if ($stmt->execute()) {
            return ['status' => 'success', 'msg' => 'Password updated successfully'];
        }
        return ['status' => 'error', 'msg' => 'Password update failed'];
    }
}

// Handle AJAX request for password change
if (isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $account = new Account($conn, $_SESSION['user_id']);
    $newPass = $_POST['password'] ?? '';
    header('Content-Type: application/json');
    echo json_encode($account->changePassword($newPass));
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('location: login.php');
    exit;
}

// Load user info & orders
$account = new Account($conn, $_SESSION['user_id']);
$userInfo = $account->getUserInfo();
$orders = $account->getOrders();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Account | EverCart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>

<?php include('includes/navbar.php'); ?>


      <!-- Account Info -->
      <div class="col-md-6">
        <div class="text-center mt-3 pt-5">
          <h3 class="font-weight-bold">Account Info</h3>
          <hr class="mx-auto">
          <div class="account-info">
            <p>Name: <span><?= htmlspecialchars($userInfo['name']) ?></span></p>
            <p>Email: <span><?= htmlspecialchars($userInfo['email']) ?></span></p>
            <p><a href="#orders" id="order-btn">Your Orders</a></p>
            <p><a href="account.php?logout=1" id="logout-btn">LogOut</a></p>
          </div>
        </div>
      </div>

      <!-- Change Password -->
      <div class="col-md-6">
        <div class="text-center mt-3 pt-4">
          <form id="account-form">
            <h3>Change Password</h3>
            <hr class="mx-auto">
            <div class="form-group mb-2">
              <label>New Password</label>
              <input type="password" class="form-control" name="password" placeholder="New Password" required/>
            </div>
            <div class="form-group mb-2">
              <label>Confirm Password</label>
              <input type="password" class="form-control" name="confirmpassword" placeholder="Confirm Password" required/>
            </div>
            <div class="form-group">
              <input type="submit" value="Change Password" class="btn btn-primary">
            </div>
            <div id="pass-msg" class="mt-2"></div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Orders Section -->
<section id="orders" class="orders container my-5 py-1">
  <div class="container mt-2">
    <h2 class="font-weight-bold text-center">Your Orders</h2>
    <hr class="mx-auto">
  </div>
  
  <table class="mt-5 pt-5 table table-striped">
    <thead>
      <tr>
        <th>Order ID</th>
        <th>Order Cost</th>
        <th>Order Status</th>
        <th>Order Date</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $orders->fetch_assoc()) { ?>
        <tr>
          <td><?= htmlspecialchars($row['order_id']) ?></td>
          <td>Rs <?= htmlspecialchars($row['order_cost']) ?></td>
          <td><?= htmlspecialchars($row['order_status']) ?></td>
          <td><?= htmlspecialchars($row['order_date']) ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</section>

<?php include('includes/footer.php'); ?>

<script>
$(document).ready(function(){
  $('#account-form').on('submit', function(e){
    e.preventDefault();
    const password = $('input[name="password"]').val();
    const confirm = $('input[name="confirmpassword"]').val();

    if(password !== confirm){
      $('#pass-msg').html('<span class="text-danger">Passwords do not match</span>');
      return;
    }

    $.post('account.php', {action: 'change_password', password: password}, function(data){
      if(data.status === 'success'){
        $('#pass-msg').html('<span class="text-success">'+data.msg+'</span>');
        $('#account-form')[0].reset();
      } else {
        $('#pass-msg').html('<span class="text-danger">'+data.msg+'</span>');
      }
    }, 'json');
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
