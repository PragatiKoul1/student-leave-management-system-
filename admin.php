<?php
session_start();
include('db.php');

if ($_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

if (isset($_POST['action'])) {
  $id = $_POST['leave_id'];
  $status = $_POST['action'];
  $remarks = $_POST['remarks'];
  mysqli_query($con, "UPDATE leave_requests SET status='$status', remarks='$remarks' WHERE leave_id=$id");
}
?>

<h3>Pending Leave Requests</h3>
<?php
$result = mysqli_query($con, "SELECT lr.*, u.name FROM leave_requests lr JOIN users u ON lr.user_id = u.user_id WHERE status='pending'");
while ($row = mysqli_fetch_assoc($result)) {
?>
  <form method="post">
    <p><?= $row['name'] ?>: <?= $row['reason'] ?></p>
    <input type="hidden" name="leave_id" value="<?= $row['leave_id'] ?>">
    <textarea name="remarks" placeholder="Remarks"></textarea>
    <button name="action" value="approved">Approve</button>
    <button name="action" value="rejected">Reject</button>
  </form>
<?php } ?>