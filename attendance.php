<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$employees_result = $conn->query("SELECT * FROM employees");

if(isset($_POST['save_attendance'])){
    $date = $_POST['date'];
    foreach($_POST['status'] as $employee_id => $status){
        $stmt = $conn->prepare("INSERT INTO attendance (employee_id, date, status) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $employee_id, $date, $status);
        $stmt->execute();
        $stmt->close();
    }
    $success = "Attendance marked successfully for $date!";
}
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Mark Daily Attendance</h2>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="attendance.php">
        <div class="mb-3">
            <label class="form-label">Select Date</label>
            <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>

        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($emp = $employees_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $emp['id'] ?></td>
                        <td><?= $emp['name'] ?></td>
                        <td>
                            <select name="status[<?= $emp['id'] ?>]" class="form-control" required>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                            </select>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <button type="submit" name="save_attendance" class="btn btn-primary w-100">Save Attendance</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
