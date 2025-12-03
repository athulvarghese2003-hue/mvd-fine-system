<?php 
require('../config/autoload.php'); 
include("header.php");

$dao = new DataAccess();

// Fetch existing data using ID
$id = $_GET['id'];
$info = $dao->getData('*', 'vehiclecategory', 'vcid=' . $id);

$file = new FileUpload();

// Pre-fill the form with existing value
$elements = array("vcategory" => $info[0]['vcategory']);
$form = new FormAssist($elements, $_POST);

$labels = array("vcategory" => "Category name");

$rules = array(
    "vcategory" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaspaceonly" => true)
);

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_update"])) {

    if ($validator->validate($_POST)) {

        $data = array(
            'vcategory' => $_POST['vcategory']
        );

        // ✅ Update instead of Insert
        if ($dao->update($data, "vehiclecategory", "vcid=" . $id)) {
            echo "<script>alert('Vehicle category updated successfully');window.location='addcategoryvehicle.php';</script>";
        } else {
            echo "<script>alert('Update failed');</script>";
        }
    }
}
?>

<html>
<head>
    <title>Update Vehicle Category</title>
</head>
<body>

<form action="" method="POST" enctype="multipart/form-data">
 
 <div class="row">
    <div class="col-md-6">
        Category Name:
        <?= $form->textBox('vcategory', array('class' => 'form-control')); ?>
        <?= $validator->error('vcategory'); ?>
    </div>
 </div>
 
 <button type="submit" name="btn_update">Update</button>
</form>

</body>
</html>
