<?php 
require('../config/autoload.php'); 
include("header.php");

$dao = new DataAccess();
$info = $dao->getData('*', 'vehicle', 'vid=' . $_GET['id']);

$file = new FileUpload();
$elements = array(
    "vcompany" => $info[0]['vcompany'],
    "vnumber" => $info[0]['vnumber'],
    "contact" => $info[0]['contact'],
    "vcategory" => $info[0]['vcategory'],
    "rto" => $info[0]['rto'],
    "owner" => $info[0]['owner']
);

$form = new FormAssist($elements, $_POST);

$labels = array(
    'vcompany' => "vehicle company",
    'vnumber' => "vehicle number",
    'contact' => "vehicle contact",
    'vcategory' => "vehicle category",
    'rto' => "rto name",
    'owner' => "owner"
);

$rules = array(
    "vcompany" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "vnumber" => array("required" => true),
    "vcategory" => array("required" => true),
    "contact" => array("required" => true, "minlength" => 10, "maxlength" => 10),
    "rto" => array("required" => true),
    "owner" => array("required" => true, "minlength" => 3, "maxlength" => 30)
);

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_insert"])) {

    if ($validator->validate($_POST)) {

        $data = array(
            'vcompany' => $_POST['vcompany'],
            'vnumber' => $_POST['vnumber'],
            'contact' => $_POST['contact'],
            'vcategory' => $_POST['vcategory'],
            'rto' => $_POST['rto'],
            'owner' => $_POST['owner']
        );

        // ✅ Use UPDATE instead of INSERT
        if ($dao->update($data, 'vehicle', 'vid=' . $_GET['id'])) {
            echo "<script>alert('Record updated successfully');</script>";
            echo "<script>location.replace('addvehicle.php');</script>";
        } else {
            $msg = "Update failed";
        }
    }
}
?>

<html>
<head></head>
<body>

<form action="" method="POST" enctype="multipart/form-data">

<div class="row">
<div class="col-md-6">
 vehicle company:
 <?= $form->textBox('vcompany',array('class'=>'form-control')); ?>
 <?= $validator->error('vcompany'); ?> 
 </div>
 </div>

<div class="row">
<div class="col-md-6">
vehicle number:
 <?= $form->textBox('vnumber',array('class'=>'form-control')); ?>
 <?= $validator->error('vnumber'); ?>
 </div>
 </div>

<div class="row">
<div class="col-md-6">
vehicle contact:
 <?= $form->textBox('contact',array('class'=>'form-control')); ?>
 <?= $validator->error('contact'); ?>
 </div>
 </div>

<div class="row">
<div class="col-md-6">
vehicle category:
 <?php
$options = $dao->createOptions('vcategory','vcid',"vehiclecategory");
echo $form->dropDownList('vcategory',array('class'=>'form-control'),$options); ?>
 <?= $validator->error('vcategory'); ?>
 </div>
 </div>

<div class="row">
<div class="col-md-6">
rto:
 <?php
$options = $dao->createOptions('rto','rid',"rtoffice");
echo $form->dropDownList('rto',array('class'=>'form-control'),$options); ?>
 <?= $validator->error('rto'); ?>
 </div>
 </div>

<div class="row">
<div class="col-md-6">
owner:
 <?= $form->textBox('owner',array('class'=>'form-control')); ?>
 <?= $validator->error('owner'); ?>
 </div>
 </div>

<button type="submit" name="btn_insert">Update</button>
</form>

</body>
</html>
