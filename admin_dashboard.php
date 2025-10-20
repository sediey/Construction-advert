<?php
session_start();
include 'database/db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

// Fetch all workers
$sql = "SELECT * FROM workers ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background-color: #f5f7fa;
      margin: 0;
      padding: 0;
    }

    /* 🔷 Top header with your color */
    header {
      background-color: #002147;
      color: #ffffff;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    }

    header h1 {
      font-size: 1.8rem;
      margin: 0;
      letter-spacing: 1px;
    }

    .logout-btn {
      background-color: #ff4b5c;
      color: #ffffff;
      text-decoration: none;
      padding: 8px 16px;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .logout-btn:hover {
      background-color: #e63b4c;
    }

    /* 🔹 Main admin container */
    .admin-container {
      max-width: 1000px;
      margin: 40px auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    h2 {
      color: #002147;
      margin-bottom: 20px;
      text-align: center;
    }

    /* 🔸 Table styling */
    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    th, td {
      border-bottom: 1px solid #ddd;
      padding: 10px;
    }

    th {
      background-color: #002147;
      color: #ffffff;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    .delete-btn {
      color: #ffffff;
      background-color: #e53935;
      text-decoration: none;
      padding: 5px 10px;
      border-radius: 4px;
      transition: background 0.2s ease;
    }

    .delete-btn:hover {
      background-color: #b71c1c;
    }

  </style>
</head>
<body>
  <header>
    <h1>Admin Dashboard</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
  </header>

  <div class="admin-container">
    <h2>Worker Advertisements</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Skill</th>
        <th>Experience</th>
        <th>Contact</th>
        <th>Action</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "
          <tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['skill']}</td>
            <td>{$row['experience']}</td>
            <td>{$row['contact']}</td>
            <td><a href='delete_worker.php?id={$row['id']}' class='delete-btn'>Delete</a></td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='6' style='text-align:center;'>No advertisements found.</td></tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
