<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();

// ✅ Delete functionality — same page, no popup, no confirmation
if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $dao->delete('user', 'uid=' . $id); // assuming your user table's primary key is uid
    header("Location: viewuser.php"); // refresh same page
    exit;
}
?>

<?php include('header.php'); ?>

<div class="container_gray_bg" id="home_feat_1">
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2 class="text-center" style="margin-top:50px; margin-bottom:30px; font-weight:bold; color:#333;">
                USER DATA
            </h2>

            <table border="1" class="table" style="margin-top:100px;">
                <tr>
                    <th>USER ID</th>
                    <th>FIRST NAME</th>
                    <th>LAST NAME</th>
                    <th>ADDRESS</th>
                    <th>DISTRICT</th>
                    <th>CONTACT</th>
                    <th>USERNAME</th>
                    <th>PASSWORD</th>
                    <th>EDIT / DELETE</th>
                </tr>

<?php
    // ✅ Define action buttons
    $actions = array(
        'edit' => array(
            'label' => 'Edit',
            'link' => 'edituser.php', // your edit user page
            'params' => array('id' => 'uid'),
            'attributes' => array('class' => 'btn btn-success')
        ),
        'delete' => array(
            'label' => 'Delete',
            'link' => 'viewuser.php', // same file
            'params' => array('deleteid' => 'uid'),
            'attributes' => array('class' => 'btn btn-danger')
        )
    );

    // ✅ Table display configuration
    $config = array(
        'srno' => true,
        'hiddenfields' => array('uid')
    );

    $join = array();

    // ✅ Select the user table fields
    $fields = array('uid', 'fname', 'lname', 'uaddress', 'diname', 'contact', 'uusername', 'upassword');

    // ✅ Generate table dynamically
    $users = $dao->selectAsTable($fields, 'user as s', 1, $join, $actions, $config);

    echo $users;
?>
            </table>
        </div>
    </div>
</div>
</div>
