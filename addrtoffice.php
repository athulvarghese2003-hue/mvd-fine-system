<?php 

 require('../config/autoload.php'); 
include("header.php");

$file=new FileUpload();
$elements=array(
        "rto"=>"","diname"=>"","address"=>"","phone"=>"");


$form=new FormAssist($elements,$_POST);



$dao=new DataAccess();

$labels=array('rto'=>"office Name","diname"=>"District name",'address'=>"address Name","phone"=>"phone number","rusername"=>"","rpassword"=>"");

$rules=array(
    "rto"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaonly"=>true),
    "diname"=>array("required"=>true),
    "address"=>array("required"=>true,"minlength"=>3,"maxlength"=>300,"alphaspaceonly"=>true),
    "phone"=>array("required"=>true,"minlength"=>10,"maxlength"=>10,"integeronly"=>true),
);
    

    
$validator = new FormValidator($rules,$labels);

if(isset($_POST["btn_insert"]))
{

if($validator->validate($_POST))
{
	


$data=array(
        'rto'=>$_POST['rto'],
	    'diname'=>$_POST['diname'],
        'address'=>$_POST['address'],
	    'phone'=>$_POST['phone'],
        
         
    );
  
    if($dao->insert($data,"rtoffice"))
    {
        echo "<script> alert('New record created successfully');</script> ";
//header('location:addrtoffice.php');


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
 office Name:
 
 <?= $form->textBox('rto',array('class'=>'form-control')); ?>
 <?= $validator->error('rto'); ?>
 
 </div>
 </div>
 <div class="row">
                     <div class="col-md-6">
 Address Name:
 
 <?= $form->textBox('address',array('class'=>'form-control')); ?>
 <?= $validator->error('address'); ?>
 
 </div>
 </div>
 <div class="row">
                     <div class="col-md-6">
 phone Number:
 
 <?= $form->textBox('phone',array('class'=>'form-control')); ?>
 <?= $validator->error('phone'); ?>
 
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


 
 
<button type="submit" name="btn_insert"  >Submit</button>
</form>


</body>

</html>


