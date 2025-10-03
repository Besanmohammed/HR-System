<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Fetch departments and employees
$departments_result = $conn->query("SELECT * FROM departments");
$employees_result = $conn->query("
    SELECT employees.id, employees.name, employees.salary, departments.name AS department_name
    FROM employees
    LEFT JOIN departments ON employees.department_id = departments.id
");

// Processing employee assignment to department
if(isset($_POST['assign_employee'])){
    $employee_id = $_POST['employee_id'];
    $department_id = $_POST['department_id'];

    $stmt = $conn->prepare("UPDATE employees SET department_id = ? WHERE id = ?");
    $stmt->bind_param("ii", $department_id, $employee_id);
    $stmt->execute();
    $stmt->close();

    $success = "Employee assigned successfully!";
}

// **After the update** Bring the employees back to show the update directly
$employees_result = $conn->query("
    SELECT employees.id, employees.name, employees.salary, departments.name AS department_name
    FROM employees
    LEFT JOIN departments ON employees.department_id = departments.id
");

?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Assign Employee to Department</h2>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <!-- Employee appointment form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="assignemployee.php">
                <div class="row g-3">
                    <div class="col-md-6">
                        <select name="employee_id" class="form-control" required>
                            <option value="">Select Employee</option>
                            <?php 
                            $employees_result->data_seek(0);
                            while($emp = $employees_result->fetch_assoc()): ?>
                                <option value="<?= $emp['id'] ?>"><?= $emp['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <select name="department_id" class="form-control" required>
                            <option value="">Select Department</option>
                            <?php 
                            $departments_result->data_seek(0);
                            while($dept = $departments_result->fetch_assoc()): ?>
                                <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" name="assign_employee" class="btn btn-success w-100 mt-2">Assign Employee</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Employee table with departments -->
    <div class="card">
        <div class="card-body">
            <h4 class="mb-3">Employees List</h4>
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Salary</th>
                        <th>Department</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $employees_result->data_seek(0);
                    while($row = $employees_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['salary'] ?></td>
                            <td><?= $row['department_name'] ?? 'Not assigned' ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>
