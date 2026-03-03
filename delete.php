<?php
session_start();
include("database.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM clients WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $_SESSION['success'] = "Row deleted successfully";

    header("Location: index.php");
    exit();
}
?>