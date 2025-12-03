<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();

// ✅ DELETE FUNCTIONALITY (no popup, no confirmation)
if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $dao->delete('rtoffice', 'rid=' . $id);
    header("Location: viewrtoffice.php");
    exit;
}
?>

<?php include('header.php'); ?>

<div class="container_gray_bg" id="home_feat_1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-center" style="margin-top:50px; margin-bottom:30px; font-weight:bold; color:#333;">
                RTOFFICE DATA
            </h2>

                <table border="1" class="table" style="margin-top:100px;">
                    <tr>
                        <th>RTO ID</th>
                        <th>RTO</th>
                        <th>ADDRESS</th>
                        <th>PHONE NUMBER</th>
                        <th>DISTRICT NAME</th>
                        <th>EDIT/DELETE</th>
                    </tr>

<?php
    // ✅ ACTION BUTTONS (Edit + Delete)
    $actions = array(
        'edit' => array(
            'label' => 'Edit',
            'link' => 'editrtoffice.php',
            'params' => array('id' => 'rid'),
            'attributes' => array('class' => 'btn btn-success')
        ),
        'delete' => array(
            'label' => 'Delete',
            'link' => 'viewrtoffice.php',
            'params' => array('deleteid' => 'rid'),
            'attributes' => array('class' => 'btn btn-danger')
        )
    );

    // ✅ CONFIGURATION
    $config = array(
        'srno' => true,
        'hiddenfields' => array('rid')
    );

    // ✅ DATABASE FIELDS
    $join = array();
    $fields = array('rid', 'rto', 'address', 'phone', 'diname');

    // ✅ DISPLAY TABLE
    $users = $dao->selectAsTable($fields, 'rtoffice as s', 1, $join, $actions, $config);
    echo $users;
?>
                </table>
            </div>
        </div>
    </div>
</div>
