<?php
// booking_submit.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

$required = ['full_name','email','contact','destination','duration'];
foreach ($required as $field) {
    if (empty($_POST[$field])) { http_response_code(400); exit; }
}

$full_name   = $_POST['full_name'];
$email       = $_POST['email'];
$contact     = $_POST['contact'];
$destination = $_POST['destination'];
$duration    = $_POST['duration'];
$description = $_POST['description'] ?? '';

$conn = new mysqli("localhost","root","","delisha_db");
if ($conn->connect_error) { http_response_code(500); exit; }

$stmt = $conn->prepare(
  "INSERT INTO bookings (full_name,email,contact,destination,duration,description) 
   VALUES (?,?,?,?,?,?)"
);
$stmt->bind_param("ssssss",
  $full_name, $email, $contact, $destination, $duration, $description
);
$stmt->execute();

$stmt->close();
$conn->close();

echo "OK";   // JS expects this
