<?php
include 'database/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post Advertisement | Construction Connect</title>
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      color: #333;
    }

    .container {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 40px;
      width: 400px;
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      color: #1f2937;
      margin-bottom: 10px;
    }

    p.success {
      color: #16a34a;
      font-weight: bold;
      background: #dcfce7;
      padding: 10px;
      border-radius: 8px;
    }

    p.error {
      color: #dc2626;
      font-weight: bold;
      background: #fee2e2;
      padding: 10px;
      border-radius: 8px;
    }

    a.button {
      display: inline-block;
      margin-top: 20px;
      background: #2563eb;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 8px;
      transition:() background 0.3s;
    }

    a.button:hover {
      background: #1d4ed8;
    }
  </style>
</head>
<body>

<div class="container">
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $skill = $_POST['skill'];
    $experience = $_POST['experience'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO workers (name, skill, experience, contact)
            VALUES ('$name', '$skill', '$experience', '$contact')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Advertisement Posted!</h2>";
        echo "<p class='success'>Your advertisement has been posted successfully.</p>";
    } else {
        echo "<h2>Oops!</h2>";
        echo "<p class='error'>Error posting your advertisement: " . $conn->error . "</p>";
    }
} else {
    echo "<h2>No data submitted</h2>";
}
$conn->close();
?>

  <a href="index.html" class="button">🏠 Go Back Home</a>
  <a href="workers.php" class="button" style="background:#10b981;">👷 View Construction Workers</a>
</div>

</body>
</html>
