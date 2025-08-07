<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

$conn = new mysqli("localhost", "root", "", "delisha_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch pending admins
$pendingAdmins = [];
$sql = "SELECT full_name, email FROM admins WHERE is_approved = 0";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pendingAdmins[] = $row;
    }
}

// Fetch all users
$allUsers = [];
$sql = "SELECT id, full_name, email FROM users";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $allUsers[] = $row;
    }
}

// Fetch all bookings
$allBookings = [];
$sql = "SELECT id, full_name, email, contact, destination, duration, description, booked_at FROM bookings ORDER BY booked_at DESC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $allBookings[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard - Delisha Tours</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f5f7fa;
      display: flex;
      height: 100vh;
    }

    .sidebar {
      width: 220px;
      background-color: #2c3e50;
      color: white;
      padding-top: 40px;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      color: white;
      padding: 15px 20px;
      text-decoration: none;
      border-bottom: 1px solid #34495e;
    }

    .sidebar a:hover {
      background-color: #1abc9c;
    }

    .content {
      flex-grow: 1;
      padding: 30px;
      overflow-y: auto;
    }

    .dashboard {
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    h1 {
      color: #2c3e50;
      text-align: center;
    }

    .section {
      display: none;
      margin-top: 30px;
    }

    .section.active {
      display: block;
    }

    table {
	  width: 100%;
	  border-collapse: collapse;
	  margin-top: 20px;
	}

	table th, table td {
	  border: 1px solid black;
	  padding: 10px;
	  text-align: left;
	}

	table th {
	  background-color:  #3498db;
	  font-weight: bold;
	}

    form {
      display: inline;
    }

    button {
      background: #28a745;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 4px;
      cursor: pointer;
    }

    .delete-btn {
      background-color: #dc3545;
    }

    .logout {
      position: fixed;
      top: 20px;
      right: 20px;
    }

    .logout button {
      background-color: #dc3545;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
    }

    /* About Us Section */
    .team-container {
      display: flex;
      gap: 40px;
      justify-content: center;
      margin-top: 20px;
    }

    .team-member {
      text-align: center;
      width: 300px;
    }

    .team-member img {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #3498db;
    }

    .team-member p {
      margin: 6px 0;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="#" onclick="showSection('admins')">Manage Admins</a>
    <a href="#" onclick="showSection('users')">Manage Users</a>
	<a href="#" onclick="showSection('bookings')">Manage Bookings</a>
    <a href="#" onclick="showSection('about-us')">About Us</a>
  </div>

  <div class="content">
    <div class="logout">
      <form method="POST" action="logout.php">
        <button type="submit">Logout</button>
      </form>
    </div>

    <div class="dashboard">
      <h1>Welcome to Delisha Dashboard</h1>
      <p style="text-align:center;font-weight:bold;color:#34495e;">Logged in as: <?php echo htmlspecialchars($_SESSION['role']); ?></p>

      <!-- Admin Management -->
      <div id="admins" class="section active">
        <h2>Pending Admin Approvals</h2>
        <?php if (!empty($pendingAdmins)): ?>
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pendingAdmins as $admin): ?>
                <tr>
                  <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($admin['email']); ?></td>
                  <td>
                    <form method="POST" action="approve_admin.php">
                      <input type="hidden" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>">
                      <button type="submit">Approve</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <p class="no-approvals">No pending admin approvals.</p>
        <?php endif; ?>
      </div>

      <!-- User Management -->
      <div id="users" class="section">
        <h2>Registered Users</h2>
        <?php if (!empty($allUsers)): ?>
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($allUsers as $user): ?>
                <tr>
                  <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($user['email']); ?></td>
                  <td>
                    <form method="POST" action="delete_user.php" onsubmit="return confirm('Are you sure you want to delete this user?');">
                      <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                      <button type="submit" class="delete-btn">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <p class="no-approvals">No users found in the system.</p>
        <?php endif; ?>
      </div>
	  <!-- Manage bookings section -->
		<div id="bookings" class="section">
		  <h2>Recent Bookings</h2>
		  <?php if (!empty($allBookings)): ?>
			<table>
			  <thead>
				<tr>
				  <th>Name</th>
				  <th>Email</th>
				  <th>Contact</th>
				  <th>Destination</th>
				  <th>Duration</th>
				  <th>Description</th>
				  <th>Date Booked</th>
				</tr>
			  </thead>
			  <tbody>
				<?php foreach ($allBookings as $booking): ?>
				  <tr>
					<td><?php echo htmlspecialchars($booking['full_name']); ?></td>
					<td><?php echo htmlspecialchars($booking['email']); ?></td>
					<td><?php echo htmlspecialchars($booking['contact']); ?></td>
					<td><?php echo htmlspecialchars($booking['destination']); ?></td>
					<td><?php echo htmlspecialchars($booking['duration']); ?></td>
					<td><?php echo htmlspecialchars($booking['description'] ?: '—'); ?></td>
					<td><?php echo htmlspecialchars($booking['booked_at']); ?></td>
				  </tr>
				<?php endforeach; ?>
			  </tbody>
			</table>
		  <?php else: ?>
			<p class="no-approvals">No bookings have been made yet.</p>
		  <?php endif; ?>
		</div>

      <!-- About Us -->
      <div id="about-us" class="section">
        <h2 style="text-align:center;">About Delisha Tours and Safari</h2>
        <p style="max-width:1000px; margin: auto;">
          Delisha Tours and Safari is a premier travel company committed to offering breathtaking travel experiences across Uganda and East Africa. We strive to connect visitors with our diverse wildlife, culture, and natural beauty through personalized and professional safari experiences.
        </p>

        <h3 style="text-align:center;margin-top:40px;">Meet the Team</h3>
        <div class="team-container">
          <div class="team-member" style="max-width:300px;">
            <p><strong>Name:</strong> Herbert Niwebyoona</p>
            <p><strong>Email:</strong> herbertniwebyona@gmail.com</p>
            <p><strong>Contact:</strong> +256 789 872 221</p>
          </div>

          <div class="team-member" style="max-width:300px;">
            <p><strong>Name:</strong> Muhaitse Joan</p>
            <p><strong>Email:</strong> muhaitse@gmail.com</p>
            <p><strong>Contact:</strong> +256 755 141 995</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function showSection(sectionId) {
      document.querySelectorAll('.section').forEach(section => {
        section.classList.remove('active');
      });
      document.getElementById(sectionId).classList.add('active');
    }
  </script>
</body>
</html>
