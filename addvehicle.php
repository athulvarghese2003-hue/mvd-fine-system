<?php 

 require('../config/autoload.php'); 
include("header.php");

$file=new FileUpload();
$elements=array(
        "vcompany"=>"","vnumber"=>"","contact"=>"","vcategory"=>"","rto"=>"","owner"=>"");


$form=new FormAssist($elements,$_POST);



$dao=new DataAccess();

$labels=array('vcompany'=>"vehicle company","contact"=>"vehicle contact","vnumber"=>"vehicle number",'vcategory'=>"vehicle category","rto"=>"rto name","owner"=>"owner");

$rules=array(
    "vcompany"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaonly"=>true),
    "vnumber"=>array("required"=>true),
    "vcategory"=>array("required"=>true),
    "contact"=>array("required"=>true,"minlength"=>10,"maxlength"=>10),
    "rto"=>array("required"=>true),
    "owner"=>array("required"=>true,"minlength"=>3,"maxlength"=>30),
    
);
    

    
$validator = new FormValidator($rules,$labels);

if(isset($_POST["btn_insert"]))
{

if($validator->validate($_POST))
{
	


$data=array(
        'vcompany'=>$_POST['vcompany'],
	    'vnumber'=>$_POST['vnumber'],
        'vcategory'=>$_POST['vcategory'],
        'contact'=>$_POST['contact'],
	    'rto'=>$_POST['rto'],
        'owner'=>$_POST['owner']       
         
    );
  
    if($dao->insert($data,"vehicle"))
    {
        echo "<script> alert('New record created successfully');</script> ";
//header('location:addvehicle.php');


    }
    else
        {$msg="Registration failed";} ?>
<?php
    


}

}
?>
<html>
<head>
</head>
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

 
 
<button type="submit" name="btn_insert"  >Submit</button>
</form>


</body>

</html>


