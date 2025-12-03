
<?php require('../config/autoload.php'); ?>

<?php
$dao=new DataAccess();
?>
<?php include('header.php'); ?>

    
    <div class="container_gray_bg" id="home_feat_1">
    <div class="container">
    	<div class="row">
            <div class="col-md-12">
                <h2 class="text-center" style="margin-top:50px; margin-bottom:30px; font-weight:bold; color:#333;">
                DISTRICT DATA
            </h2>

                <table  border="1" class="table" style="margin-top:100px;">
                    <tr>
                        
                        <th>DISTRICT ID</th>
                        <th>DISTRICT NAME</th>
                      
                        <th>EDIT/DELETE</th>
                     
                      
                    </tr>
<?php
    
    $actions=array(
    'edit'=>array('label'=>'Edit','link'=>'editdistrict.php','params'=>array('id'=>'did'),'attributes'=>array('class'=>'btn btn-success')),
    
    'delete'=>array('label'=>'Delete','link'=>'deletedistrict.php','params'=>array('id'=>'did'),'attributes'=>array('class'=>'btn btn-danger'))

    
    );

    $config=array(
        'srno'=>true,
        'hiddenfields'=>array('did')
        
        
    );

   
   $join=array(
     
    );  $fields=array('did','diname');

    $users=$dao->selectAsTable($fields,'district as s',1,$join,$actions,$config);
    
    echo $users;
                    
                    
                   
    
?>
             
                </table>
            </div>    

            
            
            
            
        </div><!-- End row -->
    </div><!-- End container -->
    </div><!-- End container_gray_bg -->
    
    
