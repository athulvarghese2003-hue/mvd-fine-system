<?php 

require('../config/autoload.php'); 
include("header.php");

$dao = new DataAccess();

// ✅ Get the employee ID from the URL
$id = $_GET['id'];

// ✅ Fetch existing data to prefill form
$info = $dao->getData('*', 'employee', 'eid=' . $id);

$file = new FileUpload();

// ✅ Prefill existing values
$elements = array(
    "ename" => $info[0]['ename'],
    "edesigination" => $info[0]['edesigination'],
    "eaddress" => $info[0]['eaddress'],
    "rto" => $info[0]['rto'],
    "ephone" => $info[0]['ephone']
);

$form = new FormAssist($elements, $_POST);

$labels = array(
    'ename' => "Employee Name",
    'rto' => "RTO Name",
    'edesigination' => "Designation",
    'eaddress' => "Address",
    'ephone' => "Phone Number"
);

$rules = array(
    "ename" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "rto" => array("required" => true),
    "edesigination" => array("required" => true, "minlength" => 3, "maxlength" => 300, "alphaspaceonly" => true),
    "eaddress" => array("required" => true, "minlength" => 3, "maxlength" => 300, "alphaspaceonly" => true),
    "ephone" => array("required" => true, "minlength" => 10, "maxlength" => 10, "integeronly" => true),
);

$validator = new FormValidator($rules, $labels);

// ✅ When the update button is clicked
if (isset($_POST["btn_update"])) {

    if ($validator->validate($_POST)) {

        $data = array(
            'ename' => $_POST['ename'],
            'rto' => $_POST['rto'],
            'edesigination' => $_POST['edesigination'],
            'eaddress' => $_POST['eaddress'],
            'ephone' => $_POST['ephone']
        );

        // ✅ Use update instead of insert
        if ($dao->update($data, "employee", "eid=" . $id)) {
            echo "<script>alert('Employee details updated successfully');window.location='addemployee.php';</script>";
        } else {
            echo "<script>alert('Update failed');</script>";
        }
    }
}
?>

<html>
<head>
    <title>Update Employee</title>
</head>
<body>

<form action="" method="POST" enctype="multipart/form-data">
 
<div class="row">
    <div class="col-md-6">
        Employee Name:
        <?= $form->textBox('ename', array('class' => 'form-control')); ?>
        <?= $validator->error('ename'); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        Designation:
        <?= $form->textBox('edesigination', array('class' => 'form-control')); ?>
        <?= $validator->error('edesigination'); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        Address:
        <?= $form->textBox('eaddress', array('class' => 'form-control')); ?>
        <?= $validator->error('eaddress'); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        Phone Number:
        <?= $form->textBox('ephone', array('class' => 'form-control')); ?>
        <?= $validator->error('ephone'); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        RTO Name:
        <?php
        $options = $dao->createOptions('rto', 'rid', 'rtoffice');
        echo $form->dropDownList('rto', array('class' => 'form-control'), $options); 
        ?>
        <?= $validator->error('rto'); ?>
    </div>
</div>

<button type="submit" name="btn_update">Update</button>
</form>

</body>
</html>
