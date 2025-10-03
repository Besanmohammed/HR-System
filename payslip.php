<?php
session_start();
include "config/db.php";

// Make sure the user is logged in.
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$employee_id = $_SESSION['employee_id'];

// Fetch employee data
$sql = "SELECT e.name, e.salary, d.name AS department
        FROM employees e
        JOIN departments d ON e.department_id = d.id
        WHERE e.id = $employee_id";
$result = $conn->query($sql);
$employee = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payslip</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow p-4">
        <h2 class="text-center mb-4">Payslip</h2>
        <p><strong>Name:</strong> <?= $employee['name'] ?></p>
        <p><strong>Department:</strong> <?= $employee['department'] ?></p>
        <p><strong>Basic Salary:</strong> $<?= number_format($employee['salary'], 2) ?></p>
        <p><strong>Date:</strong> <?= date("Y-m-d") ?></p>

        <div class="text-center mt-4">
            <button class="btn btn-dark" onclick="window.print()">Print Payslip</button>
        </div>
    </div>
</div>

</body>
</html>
