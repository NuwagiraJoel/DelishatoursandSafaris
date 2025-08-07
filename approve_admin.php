<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    if ($email) {
        $conn = new mysqli("localhost", "root", "", "delisha_db");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("UPDATE admins SET is_approved = 1 WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $stmt->close();
        $conn->close();
    }
}
header("Location: admin_dashboard.php");
exit;
?>
