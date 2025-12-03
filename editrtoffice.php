<?php 

require('../config/autoload.php'); 
include("header.php");

$dao = new DataAccess();
$id = $_GET['id']; // get record id

// Fetch existing data
$info = $dao->getData('*','rtoffice','rid='.$id);

$file = new FileUpload();
$elements = array(
    "rto" => $info[0]['rto'],
    "diname" => $info[0]['diname'],
    "address" => $info[0]['address'],
    "phone" => $info[0]['phone']
);

$form = new FormAssist($elements, $_POST);

$labels = array(
    'rto' => "Office Name",
    'diname' => "District Name",
    'address' => "Address",
    'phone' => "Phone Number"
);

$rules = array(
    "rto" => array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaonly"=>true),
    "diname" => array("required"=>true),
    "address" => array("required"=>true,"minlength"=>3,"maxlength"=>300,"alphaspaceonly"=>true),
    "phone" => array("required"=>true,"minlength"=>10,"maxlength"=>10,"integeronly"=>true)
);

$validator = new FormValidator($rules, $labels);

if(isset($_POST["btn_update"]))
{
    if($validator->validate($_POST))
    {
        $data = array(
            'rto' => $_POST['rto'],
            'diname' => $_POST['diname'],
            'address' => $_POST['address'],
            'phone' => $_POST['phone']
        );

        // ✅ Update existing record instead of inserting new one
        if($dao->update($data, "rtoffice", "rid=".$id))
        {
            echo "<script>alert('RTO Office details updated successfully');window.location='addrtoffice.php';</script>";
        }
        else
        {
            echo "<script>alert('Update failed');</script>";
        }
    }
}
?>

<html>
<head>
    <title>Update RTO Office</title>
</head>
<body>

<form action="" method="POST" enctype="multipart/form-data">
 
<div class="row">
    <div class="col-md-6">
        Office Name:
        <?= $form->textBox('rto',array('class'=>'form-control')); ?>
        <?= $validator->error('rto'); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        Address:
        <?= $form->textBox('address',array('class'=>'form-control')); ?>
        <?= $validator->error('address'); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        Phone Number:
        <?= $form->textBox('phone',array('class'=>'form-control')); ?>
        <?= $validator->error('phone'); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        District Name:
        <?php
        $options = $dao->createOptions('diname','did',"district");
        echo $form->dropDownList('diname',array('class'=>'form-control'),$options); 
        ?>
        <?= $validator->error('diname'); ?>
    </div>
</div>

<button type="submit" name="btn_update">Update</button>

</form>

</body>
</html>
