<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Add a new department
if(isset($_POST['add_department'])){
    $name = $_POST['name'];

    $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->close();

    header("Location: adddepartment.php"); 
    exit();
}

// Bring all departments
$departments_result = $conn->query("SELECT * FROM departments");
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Department Management</h2>

    <!-- Form to add a department -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="adddepartment.php">
                <div class="row g-3">
                    <div class="col-md-8">
                        <input type="text" name="name" class="form-control" placeholder="Department Name" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" name="add_department" class="btn btn-success w-100">Add Department</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Departments table -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Department Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($dept = $departments_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $dept['id'] ?></td>
                            <td><?= $dept['name'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>
