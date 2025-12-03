<?php 

 require('../config/autoload.php'); 
include("header.php");

$file=new FileUpload();
$elements=array("vcategory"=>"");


$form=new FormAssist($elements,$_POST);



$dao=new DataAccess();

$labels=array("vcategory"=>"vehicle category name");

$rules=array("vcategory"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaspaceonly"=>true));
    

    
$validator = new FormValidator($rules,$labels);

if(isset($_POST["btn_insert"]))
{

if($validator->validate($_POST))
{
	


$data=array(
       'vcategory'=>$_POST['vcategory']        
    );
  
    if($dao->insert($data,"vehiclecategory"))
    {
        echo "<script> alert('New record created successfully');</script> ";
//header('location:addcategoryvehicle.php');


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
 vehicle category name:
 
 <?= $form->textBox('vcategory',array('class'=>'form-control')); ?>
 <?= $validator->error('vcategory'); ?>
 
 </div>
 </div>
 
 
<button type="submit" name="btn_insert"  >Submit</button>
</form>


</body>

</html>


