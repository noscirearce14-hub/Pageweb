<?php
session_start();
// NOTE: Assuming db_connect.php is available and works
include('includes/db_connect.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Handle image upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['profile_image'])) {
  $targetDir = "uploads/";
  if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
  }

  $fileName = basename($_FILES["profile_image"]["name"]);
  $targetFilePath = $targetDir . $fileName;
  $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

  $allowedTypes = array('jpg', 'jpeg', 'png', 'gif');

  if (in_array(strtolower($fileType), $allowedTypes)) {
    // You might want to generate a unique file name here to prevent collisions
    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFilePath)) {
      $update = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
      $update->bind_param("si", $targetFilePath, $user_id);
      $update->execute();
    }
  }
}

// Fetch user info AND html_progress (assuming it exists in the 'users' table)
$query = $conn->prepare("SELECT name, email, profile_image, html_progress FROM users WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

// Set default progress if null (or if column isn't found for testing)
$html_progress = isset($user['html_progress']) ? (int)$user['html_progress'] : 0;
if ($html_progress < 0) $html_progress = 0;
if ($html_progress > 100) $html_progress = 100;


include('includes/header.php');
?>

<section class="py-5" style="background-color: #e9f7ef;">
  <div class="container">
    <div class="card shadow p-4 mx-auto text-center" style="max-width: 500px;">
      <h2 class="fw-bold mb-4">Your Profile</h2>

      <div class="mb-3">
        <?php if (!empty($user['profile_image'])): ?>
          <img src="<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Profile Picture" class="rounded-circle shadow" style="width:150px; height:150px; object-fit:cover;">
        <?php else: ?>
          <img src="assets/default-avatar.png" alt="Default Avatar" class="rounded-circle shadow" style="width:150px; height:150px; object-fit:cover;">
        <?php endif; ?>
      </div>

      <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <input type="file" name="profile_image" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Upload New Picture</button>
      </form>

      <hr class="my-4">

      <div class="text-start">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
      </div>

      <h5 class="mt-4 mb-2 fw-bold text-start">HTML Learning Progress</h5>
      <div class="progress mb-3">
        <div class="progress-bar progress-bar-striped bg-success" role="progressbar"
          style="width: <?php echo $html_progress; ?>%;"
          aria-valuenow="<?php echo $html_progress; ?>"
          aria-valuemin="0"
          aria-valuemax="100">
          <?php echo $html_progress; ?>% Complete
        </div>
      </div>
      <div class="mt-4">
        <a href="change_password.php" class="btn btn-warning me-2">Change Password</a>
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
      </div>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>