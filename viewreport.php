<?php 
require('../config/autoload.php'); 
include("header.php");
//include("dbcon.php");

$dao = new DataAccess();

$type = isset($_GET['type']) ? $_GET['type'] : '';

$tables = [
    'categoryvehicle' => [
        'table' => 'vehiclecategory',
        'title' => 'Vehicle Category Report',
        'fields' => [
            'vcategory' => 'Category Name'
        ]
    ],
    'district' => [
        'table' => 'district',
        'title' => 'District Report',
        'fields' => [
            'diname' => 'District Name'
        ]
    ],
    'employee' => [
        'table' => 'employee',
        'title' => 'Employee Report',
        'fields' => [
            'eid'            => 'Employee ID',
            'ename'          => 'Employee Name',
            'rto'            => 'RTO Office',
            'edesigination'  => 'Designation',
            'eaddress'       => 'Address',
            'ephone'         => 'Phone',
            'eusername'      => 'Username',
            'epassword'      => 'Password'
        ]
    ],
    'finetype' => [
        'table' => 'finename',
        'title' => 'Fine Type Report',
        'fields' => [
            'fid' => 'Fine ID',
            'fname'   => 'Fine Name',
            'famount'   => 'Amount'
        ]
    ],
    'rtoffice' => [
        'table' => 'rtoffice',
        'title' => 'RTO Office Report',
        'fields' => [
            'rid'            => 'RTO ID',
            'rto'            => 'RTO Office',
            //'edesigination'  => 'Designation',
            'address'       => 'Address',
            'phone'         => 'Phone',
            'diname'  => 'District',
             
        ]
        ],
    'user' => [
        'table' => 'user',
        'title' => 'User Report',
        'fields' => [
            'uid'            => 'User ID',
            'fname'          => 'First Name',
            'lname'            => 'Last Office',
            'uaddress'       => 'Address',
            'diname'  => 'District',
            'contact'         => 'Phone',
            'uusername'      => 'Username',
            'upassword'      => 'Password'
        ]
    ],
    'vehicle' => [
        'table' => 'vehicle',
        'title' => 'Vehicle Report',
        'fields' => [
            'vid'            => 'Vehicle ID',
            'vcompany'          => 'Vehicle Company',
            'vnumber'            => 'Vehicle Number',
            'contact'       => 'Contact',
            'vcategory'  => 'Vehicle Category',
            'rto'         => 'RTO',
            'owner'      => 'Owner',
            //'upassword'      => 'Password'
            //'vname'   => 'Vehicle Name',
            //'vnumber' => 'Vehicle Number'
        ]
    ],
    'empfine' => [
        'table' => 'empfine',
        'title' => 'Employee Fine Report',
        'fields' => [
            'vcfid'            => 'Vehicle Fine ID',
            'vnumber'          => 'Vehicle Number',
            'fname'            => 'Fine Number',
            'vcompany'       => 'Vehicle Company',
            'vcategory'  => 'Vehicle Category',
            'contact'         => 'Contact',
            'famount'      => 'Fine Amount',
            'description'      => 'Description',
            'fdate'   => 'fine Date',
            //'vnumber' => 'Vehicle Number'
        ]
    ],
];


if (!array_key_exists($type, $tables)) {
    echo "<h3 style='color:red; text-align:center;'>Invalid Report Type</h3>";
    exit;
}

$report = $tables[$type];
$table = $report['table'];
$title = $report['title'];
$fields = $report['fields'];

$data = $dao->getData('*', $table);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?></title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9fafb;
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
      margin-bottom: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background: #007bff;
      color: white;
    }
    tr:nth-child(even) {
      background: #f2f2f2;
    }
    a.back {
      display: inline-block;
      margin-bottom: 20px;
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }
    a.back:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="container">
    <a href="reports.php" class="back">← Back to Reports</a>
    <h2><?= $title ?></h2>

    <table>
      <thead>
        <tr>
          <?php foreach ($fields as $label): ?>
            <th><?= htmlspecialchars($label) ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php if ($data): ?>
          <?php foreach ($data as $row): ?>
            <tr>
              <?php foreach (array_keys($fields) as $field): ?>
                <td><?= htmlspecialchars($row[$field]) ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="<?= count($fields) ?>">No records found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
