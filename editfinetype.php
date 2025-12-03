<?php 
require('../config/autoload.php'); 
include("header.php");

$dao = new DataAccess();
$id = $_GET['id']; // Get ID from URL

// Fetch existing fine record
$info = $dao->getData('*', 'finename', 'fid=' . $id);

$file = new FileUpload();
$elements = array(
    "fname" => $info[0]['fname'],
    "famount" => $info[0]['famount']
);

$form = new FormAssist($elements, $_POST);

$labels = array(
    "fname" => "Fine Name",
    "famount" => "Fine Amount"
);

$rules = array(
    "fname" => array("required" => true, "minlength" => 3, "maxlength" => 30),
    "famount" => array("required" => true, "integeronly" => true)
);

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_update"])) {

    if ($validator->validate($_POST)) {

        $data = array(
            'fname' => $_POST['fname'],
            'famount' => $_POST['famount']
        );

        // ✅ Update instead of insert
        if ($dao->update($data, "finename", "fid=" . $id)) {
            echo "<script>alert('Fine details updated successfully');window.location='finetype.php';</script>";
        } else {
            echo "<script>alert('Update failed');</script>";
        }
    }
}
?>

<html>
<head>
    <title>Update Fine</title>
</head>
<body>

<form action="" method="POST" enctype="multipart/form-data">
 
<div class="row">
    <div class="col-md-6">
        Fine Name:
        <?= $form->textBox('fname', array('class' => 'form-control')); ?>
        <?= $validator->error('fname'); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        Fine Amount:
        <?= $form->textBox('famount', array('class' => 'form-control')); ?>
        <?= $validator->error('famount'); ?>
    </div>
</div>

<button type="submit" name="btn_update">Update</button>

</form>

</body>
</html>
