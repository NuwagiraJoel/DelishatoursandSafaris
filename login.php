<?php
session_start();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli("localhost", "root", "", "delisha_db");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $email = $_POST['email'] ?? '';
    $password_input = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if ($role === "admin") {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password_input, $user['password'])) {
        if ($role === "admin") {
            if (!$user['is_approved']) {
                $message = "Admin account pending approval.";
            } else {
                $_SESSION['user'] = $user;
                $_SESSION['role'] = 'admin';
                header("Location: admin_dashboard.php");
                exit;
            }
        } else {
            $_SESSION['user'] = $user;
            $_SESSION['role'] = 'user';
            header("Location: index.html");
            exit;
        }
    } else {
        $message = "Invalid credentials.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - Delisha Tours and Safari</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }
    h1 {
      text-align: center;
      color: #333;
    }
    input, select {
      display: block;
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      width: 100%;
      background: #28a745;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    .message {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
    p {
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h1>Login</h1>
	<?php if ($message): ?>
      <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="POST" action="">
      <input type="email" name="email" placeholder="Email" required />
      <input type="password" name="password" placeholder="Password" required />
      <select name="role">
        <option value="user">Tourist</option>
        <option value="admin">Admin</option>
      </select>
      <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
  </div>
</body>
</html>
