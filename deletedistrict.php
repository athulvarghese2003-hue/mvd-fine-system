<?php
require('../config/autoload.php');
$dao = new DataAccess();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $dao->delete('district', 'did=' . $id);
}

header('Location: viewdistrict.php'); // change to your actual page name if different
exit;
?>
