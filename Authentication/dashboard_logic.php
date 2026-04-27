<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
  echo json_encode(['error' => 'Not logged in']);
  exit();
}

echo json_encode([
  'id' => $_SESSION['id'],
  'name' => $_SESSION['fullname'],
  'email' => $_SESSION['email']
]);
?>