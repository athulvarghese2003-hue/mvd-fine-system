<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();

// ✅ Delete functionality — no popup, no message
if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $dao->delete('finename', 'fid=' . $id);
    header("Location: viewfinetype.php");
    exit;
}
?>

<?php include('header.php'); ?>

<div class="container_gray_bg" id="home_feat_1">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2 class="text-center" style="margin-top:50px; margin-bottom:30px; font-weight:bold; color:#333;">
                FINE DATA
            </h2>

        <table border="1" class="table" style="margin-top:100px;">
          <tr>
            <th>FINE ID</th>
            <th>FINE NAME</th>
            <th>FINE AMOUNT</th>
            <th>EDIT/DELETE</th>
          </tr>

<?php
  // ✅ Action buttons
  $actions = array(
      'edit' => array(
          'label' => 'Edit',
          'link' => 'editfinetype.php',
          'params' => array('id' => 'fid'),
          'attributes' => array('class' => 'btn btn-success')
      ),
      'delete' => array(
          'label' => 'Delete',
          'link' => 'viewfinetype.php',
          'params' => array('deleteid' => 'fid'),
          'attributes' => array('class' => 'btn btn-danger')
      )
  );

  // ✅ Config
  $config = array(
      'srno' => true,
      'hiddenfields' => array('fid')
  );

  // ✅ Fields
  $join = array();
  $fields = array('fid', 'fname', 'famount');

  // ✅ Display table
  $users = $dao->selectAsTable($fields, 'finename as s', 1, $join, $actions, $config);
  echo $users;
?>
        </table>
      </div>
    </div>
  </div>
</div>
