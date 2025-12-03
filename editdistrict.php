<?php
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();

// Fetch existing data based on district ID
$id = $_GET['id'];
$info = $dao->getData('*', 'district', 'did=' . $id);

$file = new FileUpload();

// Pre-fill the form with existing values
$elements = array("diname" => $info[0]['diname']);
$form = new FormAssist($elements, $_POST);

$labels = array("diname" => "District name");

$rules = array(
    "diname" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true)
);

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_update"])) {
    if ($validator->validate($_POST)) {

        $data = array(
            'diname' => $_POST['diname']
        );

        // ✅ Use update instead of insert
        if ($dao->update($data, 'district', 'did=' . $id)) {
            echo "<script>alert('District updated successfully');window.location='viewdistrict.php';</script>";
        } else {
            echo "<script>alert('Update failed');</script>";
        }
    }
}
?>

<html>
<head>
    <title>Update District</title>
</head>
<body>
<form action="" method="POST" enctype="multipart/form-data">

    <div class="row">
        <div class="col-md-6">
            District Name:
            <?= $form->textBox('diname', array('class' => 'form-control')); ?>
            <?= $validator->error('diname'); ?>
        </div>
    </div>

    <button type="submit" name="btn_update">Update</button>

</form>
</body>
</html>
