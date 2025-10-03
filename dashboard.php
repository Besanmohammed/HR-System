<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];

// Employee and Department Inquiries (Only visible to admins)
if($role == 'admin'){
    $employee_result = $conn->query("SELECT COUNT(*) AS total FROM employees");
    $employee_count = $employee_result->fetch_assoc()['total'];

    $department_result = $conn->query("SELECT COUNT(*) AS total FROM departments");
    $department_count = $department_result->fetch_assoc()['total'];

    // Number of pending leaves
    $pending_leaves_result = $conn->query("SELECT COUNT(*) AS total FROM leaves WHERE status='Pending'");
    $pending_leaves_count = $pending_leaves_result->fetch_assoc()['total'];
}

?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">

    <h2 class="mb-4 text-center">Welcome, <?= $_SESSION['username'] ?></h2>

    <div class="row g-4">

    <?php if($role == 'admin'): ?>
        <!-- Add Employee -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-user' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Add New Employee</h4>
                <a href="add_employee.php" class="btn btn-primary mt-2">Go</a>
            </div>
        </div>

        <!-- Add Department -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-building' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Add New Department</h4>
                <a href="adddepartment.php" class="btn btn-success mt-2">Go</a>
            </div>
        </div>

        <!-- Total Employees -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-group' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Total Employees</h4>
                <p class="fs-4"><?= $employee_count ?></p>
            </div>
        </div>

        <!-- Total Departments -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-building' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Total Departments</h4>
                <p class="fs-4"><?= $department_count ?></p>
            </div>
        </div>

        <!-- Assign Employees -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-transfer-alt' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Assign Employees</h4>
                <a href="assignemployee.php" class="btn btn-primary mt-2">Go</a>
            </div>
        </div>

        <!-- Attendance -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-calendar-check' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Attendance</h4>
                <a href="attendance.php" class="btn btn-warning mt-2">Go</a>
            </div>
        </div>

        <!-- View Attendance -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-book' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">View Attendance</h4>
                <a href="view_attendance.php" class="btn btn-primary mt-2">Go</a>
            </div>
        </div>

        <!-- Attendance Report -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-line-chart' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Attendance Report</h4>
                <a href="attendance_report.php" class="btn btn-info mt-2">Go</a>
            </div>
        </div>

        <!-- Leave Requests -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-time-five' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Leave Requests</h4>
                <a href="admin_leave.php" class="btn btn-info mt-2">Go</a>
            </div>
        </div>

    <!-- Leave Request(only emloyees)-->
    <?php elseif($role == 'employee'): ?>
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-time-five' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Leave Request</h4>
                <a href="leave_request.php" class="btn btn-info mt-2">Go</a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Admin Leave Management -->
    <?php if($_SESSION['role'] == 'admin'): ?>
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-task' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Admin Leave Management</h4>
                <a href="admin_leave.php" class="btn btn-dark mt-2">Go</a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Payslip -->
    <?php if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'employee'): ?>
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-file' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Payslip</h4>
                <a href="payslip.php" class="btn btn-info mt-2">View</a>
            </div>
        </div>
    <?php endif; ?>

    <?php if($role == 'admin'): ?>
        <!-- Pending Leaves -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-time' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Pending Leaves</h4>
                <p class="fs-4"><?= $pending_leaves_count ?></p>
            </div>
        </div>

        <!-- Employee Report -->
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4 rounded shadow-sm bg-white">
                <i class='bx bx-list-ul' style="font-size:40px;color:#555;"></i>
                <h4 class="mt-2">Employees Report</h4>
                <a href="report_employees.php" class="btn btn-secondary mt-2">View</a>
            </div>
        </div>
    <?php endif; ?>

    </div>

</div>

<?php include "includes/footer.php"; ?>

<style>
.dashboard-card {
    transition: transform 0.2s;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    min-height: 220px; 
    padding: 20px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    text-align: center;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

.dashboard-card h4 {
    margin-top: 15px;
    margin-bottom: 10px;
}

.dashboard-card p.fs-4 {
    margin: 0;
    font-size: 1.5rem;
}

</style>
