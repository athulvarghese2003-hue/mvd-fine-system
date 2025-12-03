<?php 
require('../config/autoload.php');

$dao = new DataAccess();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // perform delete
    if ($dao->delete("category", "category_id = $id")) {
        header("Location: categoryview.php");
        exit();
    } else {
        echo "Failed to delete category.";
    }
} else {
    echo "Invalid request.";
}
?>
