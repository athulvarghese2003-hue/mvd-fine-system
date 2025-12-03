<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();

// ✅ Delete functionality — same page, no popup, no confirmation
if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $dao->delete('employee', 'eid=' . $id);
    header("Location: viewemployee.php"); // <-- change this to your file name if different
    exit;
}
?>

<?php include('header.php'); ?>

<div class="container_gray_bg" id="home_feat_1">
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2 class="text-center" style="margin-top:50px; margin-bottom:30px; font-weight:bold; color:#333;">
                EMPLOYEE DATA
            </h2>

            <table border="1" class="table" style="margin-top:100px;">
                <tr>
                    <th>EMPLOYEE ID</th>
                    <th>EMPLOYEE NAME</th>
                    <th>RTO</th>
                    <th>EMPLOYEE DESIGNATION</th>
                    <th>EMPLOYEE ADDRESS</th>
                    <th>EMPLOYEE PHONE</th>
                    <th>EDIT/DELETE</th>
                </tr>

<?php
    // ✅ Define actions
    $actions = array(
        'edit' => array(
            'label' => 'Edit',
            'link' => 'editemployee.php',
            'params' => array('id' => 'eid'),
            'attributes' => array('class' => 'btn btn-success')
        ),
        'delete' => array(
            'label' => 'Delete',
            'link' => 'viewemployee.php', // <-- same file
            'params' => array('deleteid' => 'eid'),
            'attributes' => array('class' => 'btn btn-danger')
        )
    );

    $config = array(
        'srno' => true,
        'hiddenfields' => array('eid')
    );

    $join = array();

    // ✅ Correct field list (no duplicates)
    $fields = array('eid', 'ename', 'rto', 'edesigination', 'eaddress', 'ephone');

    // ✅ Generate table using DAO helper
    $users = $dao->selectAsTable($fields, 'employee as s', 1, $join, $actions, $config);

    echo $users;
?>
            </table>
        </div>
    </div>
</div>
</div>
