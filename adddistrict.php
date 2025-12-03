<?php 

 require('../config/autoload.php'); 
include("header.php");

$file=new FileUpload();
$elements=array("diname"=>"");


$form=new FormAssist($elements,$_POST);



$dao=new DataAccess();

$labels=array("diname"=>"District name");

$rules=array("diname"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaonly"=>true));
    

    
$validator = new FormValidator($rules,$labels);

if(isset($_POST["btn_insert"]))
{

if($validator->validate($_POST))
{
	


$data=array(
       'diname'=>$_POST['diname']        
    );
  
    if($dao->insert($data,"district"))
    {
        echo "<script> alert('New record created successfully');</script> ";
//header('location:district.php');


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
 District name:
 <?= $form->textBox('diname',array('class'=>'form-control')); ?>
 <?= $validator->error('diname'); ?>
 </div>
 </div>
<button type="submit" name="btn_insert"  >Submit</button>
</form>
</body>
</html>


