<?php
require('../config/autoload.php');
include("header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Reports</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f7f9fc;
      padding: 40px;
    }

    .container {
      max-width: 1000px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    .report-list {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 15px;
      margin-bottom: 40px;
    }

    .report-item {
      background: #007bff;
      color: white;
      text-align: center;
      padding: 15px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    .report-item:hover {
      background: #0056b3;
      transform: scale(1.05);
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>📊 Admin Reports</h2>

    <div class="report-list">
      <a class="report-item" href="viewreport.php?type=categoryvehicle">Vehicle Category</a>
      <a class="report-item" href="viewreport.php?type=district">District</a>
      <a class="report-item" href="viewreport.php?type=employee">Employee</a>
      <a class="report-item" href="viewreport.php?type=finetype">Fine Type</a>
      <a class="report-item" href="viewreport.php?type=rtoffice">RTO Office</a>
      <a class="report-item" href="viewreport.php?type=user">User</a>
      <a class="report-item" href="viewreport.php?type=vehicle">Vehicle</a>
      <a class="report-item" href="viewreport.php?type=empfine">Employee Fine Details</a>
    </div>
  </div>
</body>
</html>
