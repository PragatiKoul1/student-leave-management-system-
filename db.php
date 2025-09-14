<?php
$con = mysqli_connect("localhost", "root", "", "leave_system");
if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}
?>