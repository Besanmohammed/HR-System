<?php
session_start();
include "config/db.php";

// Verify your login
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Only admins can enter
if($_SESSION['role'] != 'admin'){
    echo "<div class='alert alert-danger text-center'>Access Denied</div>";
    exit();
}

// Employee inquiry with departments
$sql = "SELECT e.id, e.name, d.name AS department 
        FROM employees e
        JOIN departments d ON e.department_id = d.id";
$result = $conn->query($sql);

include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Employees by Department</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Employee Name</th>
                <th>Department</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['department'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include "includes/footer.php"; ?>
