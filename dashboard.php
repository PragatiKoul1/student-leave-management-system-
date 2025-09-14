<?php
session_start();
include('db.php');

if ($_SESSION['role'] !== 'student') {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['apply'])) {
  $start = $_POST['start_date'];
  $end = $_POST['end_date'];
  $reason = $_POST['reason'];
  mysqli_query($con, "INSERT INTO leave_requests (user_id, start_date, end_date, reason) VALUES ($user_id, '$start', '$end', '$reason')");
}
?>
<form method="post">
  <input type="date" name="start_date" required>
  <input type="date" name="end_date" required>
  <textarea name="reason" required></textarea>
  <button type="submit" name="apply">Apply Leave</button>
</form>

<h3>Your Leave History</h3>
<?php
$result = mysqli_query($con, "SELECT * FROM leave_requests WHERE user_id=$user_id");
while ($row = mysqli_fetch_assoc($result)) {
  echo "{$row['start_date']} to {$row['end_date']} - {$row['status']}<br>";
}
?>