<?php
session_start();
include 'database/db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $sql = "DELETE FROM workers WHERE id=$id";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Advertisement deleted successfully!');
          window.location.href='admin_dashboard.php';</script>";
  } else {
    echo "Error deleting record: " . $conn->error;
  }
}
$conn->close();
?>
