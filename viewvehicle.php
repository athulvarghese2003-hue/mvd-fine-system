<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();

// 🔹 Delete logic (no popup, no message)
if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $dao->delete('vehicle', 'vid=' . $id);
    header("Location: viewvehicle.php"); // reload same page after delete
    exit;
}
?>

<?php include('header.php'); ?>

<div class="container_gray_bg" id="home_feat_1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-center" style="margin-top:50px; margin-bottom:30px; font-weight:bold; color:#333;">
                VEHICLE DATA
            </h2>

                <table border="1" class="table" style="margin-top:100px;">
                    <tr>
                        <th>VEHICLE ID</th>
                        <th>VEHICLE COMPANY</th>
                        <th>VEHICLE NUMBER</th>
                        <th>CONTACT NUMBER</th>
                        <th>VEHICLE CATEGORY</th>
                        <th>RTO</th>
                        <th>OWNER</th>
                        <th>EDIT/DELETE</th>
                    </tr>

                    <?php
                    $actions = array(
                        'edit' => array(
                            'label' => 'Edit',
                            'link' => 'editvehicle.php',
                            'params' => array('id' => 'vid'),
                            'attributes' => array('class' => 'btn btn-success')
                        ),
                        // ✅ Delete now works — same page with ?deleteid=
                        'delete' => array(
                            'label' => 'Delete',
                            'link' => 'viewvehicle.php',
                            'params' => array('deleteid' => 'vid'),
                            'attributes' => array('class' => 'btn btn-danger')
                        )
                    );

                    $config = array(
                        'srno' => true,
                        'hiddenfields' => array('vid')
                    );

                    $join = array();
                    $fields = array('vid', 'vcompany', 'vnumber', 'contact', 'vcategory', 'rto', 'owner');

                    $users = $dao->selectAsTable($fields, 'vehicle as s', 1, $join, $actions, $config);

                    echo $users;
                    ?>
                </table>
            </div>
        </div>
    </div>
</div>
