<?php include 'database/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Construction Workers</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 0;
    }

    /* 🔷 Header with the requested color */
    header {
      background-color: #002147;
      color: #ffffff;
      text-align: center;
      padding: 25px 0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    header h1 {
      margin: 0;
      font-size: 2rem;
      letter-spacing: 1px;
    }

    /* 🔹 Container for workers */
    .workers-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 20px;
      padding: 30px;
    }

    .worker-card {
      background: #ffffff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 20px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .worker-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    .worker-card h2 {
      color: #002147;
      margin-top: 0;
    }

    .worker-card p {
      margin: 5px 0;
      color: #333;
    }

    /* 🔙 Back to home button */
    .back-home {
      display: block;
      text-align: center;
      margin: 20px auto;
      background: #004aad;
      color: white;
      text-decoration: none;
      padding: 10px 25px;
      border-radius: 6px;
      font-weight: bold;
      width: fit-content;
      transition: background 0.3s ease;
    }

    .back-home:hover {
      background: #005bd1;
    }

  </style>
</head>
<body>

  <header>
    <h1>Available Construction Workers</h1>
  </header>

  <a href="index.html" class="back-home">🏠 Back to Home</a>

  <div class="workers-container">
    <?php
    $sql = "SELECT * FROM workers ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "
            <div class='worker-card'>
              <h2><strong>Name & Surname:</strong> {$row['name']}</h2>
              <p><strong>Skill:</strong> {$row['skill']}</p>
              <p><strong>Experience:</strong> {$row['experience']}</p>
              <p><strong>Contact:</strong> {$row['contact']}</p>
            </div>
            ";
        }
    } else {
        echo "<p style='text-align:center; color:#555;'>No advertisements yet. Be the first to post!</p>";
    }
    $conn->close();
    ?>
  </div>

</body>
</html>
