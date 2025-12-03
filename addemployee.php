<?php 

 require('../config/autoload.php'); 
include("header.php");

$file=new FileUpload();
$elements=array(
        "ename"=>"","edesigination"=>"","eaddress"=>"","rto"=>"","ephone"=>"","eusername"=>"","epassword"=>"");


$form=new FormAssist($elements,$_POST);



$dao=new DataAccess();

$labels=array('ename'=>"employee Name","rto"=>"rto name",'edesigination'=>"desigination Name",'eaddress'=>"address Name","ephone"=>"phone number",'eusername'=>"username",'epassword'=>"password");

$rules=array(
    "ename"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaonly"=>true),
    "rto"=>array("required"=>true),
    "edesigination"=>array("required"=>true,"minlength"=>3,"maxlength"=>300,"alphaspaceonly"=>true),
    "eaddress"=>array("required"=>true,"minlength"=>3,"maxlength"=>300,"alphaspaceonly"=>true),
    "ephone"=>array("required"=>true,"minlength"=>10,"maxlength"=>10,"integeronly"=>true),
    "eusername"=>array("required"=>true,"minlength"=>5,"maxlength"=>30),
    "epassword"=>array("required"=>true,"minlength"=>3,"maxlength"=>8)
);
    

    
$validator = new FormValidator($rules,$labels);

if(isset($_POST["btn_insert"]))
{

if($validator->validate($_POST))
{
	


$data=array(
        'ename'=>$_POST['ename'],
	    'rto'=>$_POST['rto'],
        'edesigination'=>$_POST['edesigination'],
        'eaddress'=>$_POST['eaddress'],
	    'ephone'=>$_POST['ephone'],
        'eusername'=>$_POST['eusername'],
        'epassword'=>$_POST['epassword']
        
        
         
    );
  
    if($dao->insert($data,"employee"))
    {
        echo "<script> alert('New record created successfully');</script> ";
//header('location:addemployee.php');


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
 employee Name:
 
 <?= $form->textBox('ename',array('class'=>'form-control')); ?>
 <?= $validator->error('ename'); ?>
 
 </div>
 </div>
 <div class="row">
<div class="col-md-6">
 desigination Name:
 
 <?= $form->textBox('edesigination',array('class'=>'form-control')); ?>
 <?= $validator->error('edesigination'); ?>
 
 </div>
 </div>
 <div class="row">
                     <div class="col-md-6">
 Address Name:
 
 <?= $form->textBox('eaddress',array('class'=>'form-control')); ?>
 <?= $validator->error('eaddress'); ?>
 
 </div>
 </div>
 <div class="row">
                     <div class="col-md-6">
 phone Number:
 
 <?= $form->textBox('ephone',array('class'=>'form-control')); ?>
 <?= $validator->error('ephone'); ?>
 
 </div>
 </div> 
 <div class="row">
                     <div class="col-md-6">
 rto name:
  <?php

 $options = $dao->createOptions('rto','rid',"rtoffice");
 echo $form->dropDownList('rto',array('class'=>'form-control'),$options); 
 ?>
 <?= $validator->error('rto'); ?>
 
 </div>
 </div>
 <div class="row">
<div class="col-md-6">
username:
 
 <?= $form->textBox('eusername',array('class'=>'form-control')); ?>
 <?= $validator->error('eusername'); ?>
 </div>
 </div> 
 <div class="row">
 <div class="col-md-6">
 password:
 
 <?= $form->textBox('epassword',array('class'=>'form-control')); ?>
 <?= $validator->error('epassword'); ?>
 
 </div>
 </div> 
 
<button type="submit" name="btn_insert"  >Submit</button>
</form>


</body>

</html>


