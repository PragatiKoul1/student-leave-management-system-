<?php
$students = [
  'student1@example.com' => 'student123',
  'student2@example.com' => 'student123',
  'student3@example.com' => 'student123',
  'student4@example.com' => 'student123',
  'student5@example.com' => 'student123',
  'student6@example.com' => 'student123',
  'student7@example.com' => 'student123',
  'student8@example.com' => 'student123',
  'student9@example.com' => 'student123',
  'student10@example.com' => 'student123',
];

foreach ($students as $email => $plainPassword) {
  $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
  echo "('$email', '$hash'),<br>";
}
?>