<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Bring all employees to choose from.
$employees_result = $conn->query("SELECT * FROM employees");

// Processing employee selection
$selected_employee_id = $_POST['employee_id'] ?? null;
$attendance_records = [];

if($selected_employee_id){
    $stmt = $conn->prepare("
        SELECT date, status 
        FROM attendance 
        WHERE employee_id = ? 
        ORDER BY date DESC
    ");
    $stmt->bind_param("i", $selected_employee_id);
    $stmt->execute();
    $attendance_records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">View Attendance Record</h2>

    <!-- Employee selection form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="view_attendance.php" class="row g-3">
                <div class="col-md-8">
                    <select name="employee_id" class="form-control" required>
                        <option value="">Select Employee</option>
                        <?php while($emp = $employees_result->fetch_assoc()): ?>
                            <option value="<?= $emp['id'] ?>" <?= ($selected_employee_id == $emp['id']) ? 'selected' : '' ?>>
                                <?= $emp['name'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">View Attendance</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance records table-->
    <?php if($selected_employee_id): ?>
        <div class="card">
            <div class="card-body">
                <h4 class="mb-3">Attendance Records</h4>
                <?php if(count($attendance_records) > 0): ?>
                    <table class="table table-bordered table-striped text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($attendance_records as $record): ?>
                                <tr>
                                    <td><?= $record['date'] ?></td>
                                    <td><?= $record['status'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center">No attendance records found for this employee.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>
