<?php 

 require('../config/autoload.php'); 
include("header.php");

$file=new FileUpload();
$elements=array("fname"=>"","famount"=>"");


$form=new FormAssist($elements,$_POST);



$dao=new DataAccess();

$labels=array("fname"=>"fine name","fname"=>"fine amount");

$rules=array(
    "fname"=>array("required"=>true,"minlength"=>3,"maxlength"=>30),
    "famount"=>array("required"=>true));
    

    
$validator = new FormValidator($rules,$labels);

if(isset($_POST["btn_insert"]))
{

if($validator->validate($_POST))
{
	


$data=array(
       'fname'=>$_POST['fname'],
       'famount'=>$_POST['famount']         
    );
  
    if($dao->insert($data,"finename"))
    {
        echo "<script> alert('New record created successfully');</script> ";
//header('location:finetype.php');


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
 fine name:
 
 <?= $form->textBox('fname',array('class'=>'form-control')); ?>
 <?= $validator->error('fname'); ?>
 
 </div>
 </div>
 <div class="row">
 <div class="col-md-6">
 fine amount:
 
 <?= $form->textBox('famount',array('class'=>'form-control')); ?>
 <?= $validator->error('famount'); ?>
 
 </div>
 </div>
 
 
<button type="submit" name="btn_insert"  >Submit</button>
</form>


</body>

</html>


