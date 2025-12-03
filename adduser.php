<?php 

 require('../config/autoload.php'); 
include("header.php");

$file=new FileUpload();
$elements=array(
        "fname"=>"","lname"=>"","uaddress"=>"","diname"=>"","contact"=>"","uusername"=>"","upassword"=>"");


$form=new FormAssist($elements,$_POST);



$dao=new DataAccess();

$labels=array('fname'=>"first name","lname"=>"last name","uaddress"=>"address","diname"=>"district",'contact'=>"contact","uusername"=>"username","upassword"=>"password");

$rules=array(
    "fname"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaonly"=>true),
    "lname"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaonly"=>true),
    "uaddress"=>array("required"=>true,"minlength"=>5,"maxlength"=>100),
    "diname"=>array("required"=>true),
    "contact"=>array("required"=>true,"minlength"=>10,"maxlength"=>100),
    "uusername"=>array("required"=>true,"minlength"=>3,"maxlength"=>30),
    "upassword"=>array("required"=>true,"minlength"=>3,"maxlength"=>8)
);
    

    
$validator = new FormValidator($rules,$labels);

if(isset($_POST["btn_insert"]))
{

if($validator->validate($_POST))
{
	


$data=array(
        'fname'=>$_POST['fname'],
	    'lname'=>$_POST['lname'],
        'uaddress'=>$_POST['uaddress'],
        'diname'=>$_POST['diname'],
        'contact'=>$_POST['contact'],
	    'uusername'=>$_POST['uusername'],
        'uusername'=>$_POST['uusername'],
        'upassword'=>$_POST['upassword']
        
         
    );
  
    if($dao->insert($data,"user"))
    {
        echo "<script> alert('New record created successfully');</script> ";
//header('location:adduser.php');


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
 first Name:
 
 <?= $form->textBox('fname',array('class'=>'form-control')); ?>
 <?= $validator->error('fname'); ?>
 
 </div>
 </div>
 <div class="row">
                     <div class="col-md-6">
 Last Name:
 
 <?= $form->textBox('lname',array('class'=>'form-control')); ?>
 <?= $validator->error('lname'); ?>
 
 </div>
 </div>
 <div class="row">
                     <div class="col-md-6">
 Address:
 
 <?= $form->textBox('uaddress',array('class'=>'form-control')); ?>
 <?= $validator->error('uaddress'); ?>
 
 </div>
 </div>

 <div class="row">
                     <div class="col-md-6">
 District name:
 
 <?php
                     $options = $dao->createOptions('diname','did',"district");
                     echo $form->dropDownList('diname',array('class'=>'form-control'),$options); ?>
 <?= $validator->error('diname'); ?>
 
 </div>
 </div>
 <div class="row">
                     <div class="col-md-6">
 contact:
 
 <?= $form->textBox('contact',array('class'=>'form-control')); ?>
 <?= $validator->error('contact'); ?>
 
 </div>
 </div> 
 <div class="row">
<div class="col-md-6">
username:
 
 <?= $form->textBox('uusername',array('class'=>'form-control')); ?>
 <?= $validator->error('uusername'); ?>
 </div>
 </div> 
 <div class="row">
 <div class="col-md-6">
 password:
 
 <?= $form->textBox('upassword',array('class'=>'form-control')); ?>
 <?= $validator->error('upassword'); ?>
 
 </div>
 </div> 
 
 
<button type="submit" name="btn_insert"  >Submit</button>
</form>


</body>

</html>


