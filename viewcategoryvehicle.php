<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();

// ✅ Delete functionality — no popup, no confirmation
if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $dao->delete('vehiclecategory', 'vcid=' . $id);
    header("Location: viewcategoryvehicle.php");
    exit;
}
?>

<?php include('header.php'); ?>

<div class="container_gray_bg" id="home_feat_1">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2 class="text-center" style="margin-top:50px; margin-bottom:30px; font-weight:bold; color:#333;">
                CATEGORY VEHICLE DATA
            </h2>

        <table border="1" class="table" style="margin-top:100px;">
          <tr>
            <th>VEHICLE CATEGORY ID</th>
            <th>VEHICLE CATEGORY</th>
            <th>EDIT/DELETE</th>
          </tr>

<?php
  // ✅ Action buttons
  $actions = array(
      'edit' => array(
          'label' => 'Edit',
          'link' => 'editcategoryvehicle.php',
          'params' => array('id' => 'vcid'),
          'attributes' => array('class' => 'btn btn-success')
      ),
      'delete' => array(
          'label' => 'Delete',
          'link' => 'viewcategoryvehicle.php',
          'params' => array('deleteid' => 'vcid'),
          'attributes' => array('class' => 'btn btn-danger')
      )
  );

  $config = array(
      'srno' => true,
      'hiddenfields' => array('vcid')
  );

  $join = array();
  $fields = array('vcid', 'vcategory');

  $users = $dao->selectAsTable($fields, 'vehiclecategory as s', 1, $join, $actions, $config);
  echo $users;
?>
        </table>
      </div>
    </div>
  </div>
</div>
