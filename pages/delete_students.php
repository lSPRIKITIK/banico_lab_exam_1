<?php
include "../db.php";

if (isset($_GET['id'])) {
    
    $id = intval($_GET['id']);
    $sql = "DELETE FROM students WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: students_list.php");
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
    
} else {
    header("Location: students_list.php");
    exit;
}
?>