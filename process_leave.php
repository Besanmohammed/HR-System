<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['action'])){
    $leave_id = $_GET['id'];
    $action = $_GET['action'];

    if($action == 'approve'){
        $status = 'Approved';
    } elseif($action == 'reject'){
        $status = 'Rejected';
    } else {
        header("Location: admin_leave.php");
        exit();
    }

    $stmt = $conn->prepare("UPDATE leaves SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $leave_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_leave.php");
    exit();
} else {
    header("Location: admin_leave.php");
    exit();
}
?>
