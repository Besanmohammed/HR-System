<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Fetch employee data by ID
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows != 1){
        echo "Employee not found!";
        exit();
    }
    $employee = $result->fetch_assoc();
} else {
    header("Location: add_employee.php");
    exit();
}

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $department_id = $_POST['department_id'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("UPDATE employees SET name=?, department_id=?, salary=? WHERE id=?");
    $stmt->bind_param("siii", $name, $department_id, $salary, $id);
    $stmt->execute();

    header("Location: add_employee.php");
    exit();
}
$departments = $conn->query("SELECT * FROM departments");
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Edit Employee</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Employee Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($employee['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-control" required>
                <?php while($dept = $departments->fetch_assoc()): ?>
                    <option value="<?= $dept['id'] ?>" <?= ($dept['id'] == $employee['department_id']) ? "selected" : "" ?>>
                        <?= htmlspecialchars($dept['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Salary</label>
            <input type="number" name="salary" class="form-control" value="<?= $employee['salary'] ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update Employee</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
