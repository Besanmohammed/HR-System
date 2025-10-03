<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

//Add a new employee
if(isset($_POST['add_employee'])){
    $name = $_POST['name'];
    $department_id = $_POST['department_id'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("INSERT INTO employees (name, department_id, salary) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $name, $department_id, $salary);
    $stmt->execute();
    $stmt->close();

    header("Location: add_employee.php");
    exit();
}

// Bring all employees
$employees_result = $conn->query("
    SELECT employees.id, employees.name, employees.salary, departments.name AS department_name 
    FROM employees 
    LEFT JOIN departments ON employees.department_id = departments.id
");

// Bring all departments to the form
$departments_result = $conn->query("SELECT * FROM departments");
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Employee Management</h2>

    <!-- Form to add an employee -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="add_employee.php">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="name" class="form-control" placeholder="Employee Name" required>
                    </div>
                    <div class="col-md-4">
                        <select name="department_id" class="form-control" required>
                            <option value="">Select Department</option>
                            <?php while($dept = $departments_result->fetch_assoc()): ?>
                                <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="salary" class="form-control" placeholder="Salary" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="add_employee" class="btn btn-primary w-100">Add</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Employee table -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Salary</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $employees_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['department_name'] ?></td>
                            <td><?= $row['salary'] ?></td>
                            <td>
                                <a href="edit_employee.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="deleteemloyee.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>
