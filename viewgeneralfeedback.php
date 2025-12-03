<?php
// --- Database connection ---
$servername = "localhost"; 
$username = "root";          // change if needed
$password = "";              // change if needed
$dbname = "mvd"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// --- Fetch feedbacks from database ---
$sql = "SELECT * FROM feedback ORDER BY date1 DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>View Feedbacks</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #0078d7;
      color: white;
      text-align: center;
      padding: 1rem 0;
      font-size: 1.5rem;
    }

    .container {
      max-width: 800px;
      margin: 2rem auto;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      padding: 2rem;
    }

    .feedback {
      border-bottom: 1px solid #e0e0e0;
      padding: 1rem 0;
    }

    .feedback:last-child {
      border-bottom: none;
    }

    .feedback h3 {
      margin: 0;
      color: #0078d7;
    }

    .feedback p {
      margin: 0.5rem 0 0;
      color: #555;
    }

    .rating {
      color: #ffa500;
      margin-top: 0.3rem;
    }

    .date {
      color: #999;
      font-size: 0.85rem;
    }

    .no-feedback {
      text-align: center;
      color: #777;
      font-style: italic;
    }

    footer {
      text-align: center;
      padding: 1rem;
      color: #777;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <header>FEEDBACKS BY USER AND EMPLOYEE</header>

  <div class="container">
    <?php
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<div class='feedback'>";
        echo "<h3>" . htmlspecialchars($row['email']) . "</h3>";
        echo "<div class='rating'>" . str_repeat("★", $row['rating']) . str_repeat("☆", 5 - $row['rating']) . "</div>";
        echo "<p>" . htmlspecialchars($row['comments']) . "</p>";
        echo "<p>" . htmlspecialchars($row['date1']) . "</p>";
        echo "</div>";
      }
    } else {
      echo "<div class='no-feedback'>No feedbacks available yet.</div>";
    }
    $conn->close();
    ?>
  </div>

  <footer>&copy; 2025 Feedback Viewer</footer>
</body>
</html>
