<?php
session_start();
include('server/connection.php'); // your DB connection

class Auth {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function login(string $email, string $password): array {
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['status' => 'error', 'msg' => 'Invalid email address'];
        }

        $stmt = $this->conn->prepare(
            "SELECT user_id, user_name, user_email, user_password FROM users WHERE user_email = ? LIMIT 1"
        );

        if (!$stmt) return ['status' => 'error', 'msg' => 'Database error: failed to prepare statement'];

        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows !== 1) {
            return ['status' => 'error', 'msg' => 'No account found with this email'];
        }

        $stmt->bind_result($user_id, $user_name, $user_email, $hashed_password);
        $stmt->fetch();

        if (!password_verify($password, $hashed_password)) {
            return ['status' => 'error', 'msg' => 'Incorrect password'];
        }

        $this->setSession($user_id, $user_name, $user_email);

        return ['status' => 'success', 'msg' => 'Logged in successfully'];
    }

    private function setSession(int $user_id, string $user_name, string $user_email): void {
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $user_name;
        $_SESSION['user_email'] = $user_email;
        $_SESSION['logged_in'] = true;
    }
}

// Handle AJAX login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $auth = new Auth($conn);
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    header('Content-Type: application/json');
    echo json_encode($auth->login($email, $password));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | EverCart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<?php include('includes/navbar.php'); ?>

<section class="my-5 py-5">
  <div class="container text-center mt-3 pt-5">
    <h2 class="form-weight-bold">Login</h2>
    <hr class="mx-auto">
  </div>
  <div class="mx-auto container">
    <form id="login-form">
      <div id="login-msg" class="text-center mb-3"></div>
      <div class="form-group mb-2">
        <label>Email</label>
        <input type="email" class="form-control" name="email" placeholder="Email" required/>
      </div>
      <div class="form-group mb-2">
        <label>Password</label>
        <input type="password" class="form-control" name="password" placeholder="Password" required/>
      </div>
      <div class="form-group">
        <input type="submit" class="btn btn-primary" value="Login"/>
      </div>
      <div class="form-group">
        <a href="register.php" class="btn">Do Not Have Account? Register</a>
      </div>
    </form>
  </div>
</section>

<?php include('includes/footer.php'); ?>


<script>
document.getElementById('login-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    formData.append('action', 'login');

    const msgDiv = document.getElementById('login-msg');
    msgDiv.textContent = '';

    try {
        const res = await fetch('login.php', { method: 'POST', body: formData });
        const data = await res.json();

        if (data.status === 'success') {
            msgDiv.innerHTML = `<span class="text-success">${data.msg}</span>`;
            setTimeout(() => window.location.href = 'account.php', 1000);
        } else {
            msgDiv.innerHTML = `<span class="text-danger">${data.msg}</span>`;
        }
    } catch (err) {
        msgDiv.innerHTML = `<span class="text-danger">Server error. Try again.</span>`;
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
