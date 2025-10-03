<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Bring all employees to check
$employees_result = $conn->query("SELECT * FROM employees");

// Processing the form upon submission
$report = [];
if(isset($_POST['generate_report'])){
    $employee_id = $_POST['employee_id'];
    $month = $_POST['month'];
    $year = $_POST['year'];

    $query = "SELECT e.name AS employee_name, 
            SUM(a.status='Present') AS total_present, 
            SUM(a.status='Absent') AS total_absent
            FROM attendance a
            JOIN employees e ON a.employee_id = e.id
            WHERE MONTH(a.date) = ? AND YEAR(a.date) = ?";

    $params = [$month, $year];

    if($employee_id != "all"){
        $query .= " AND e.id = ?";
        $params[] = $employee_id;
    }

    $query .= " GROUP BY e.id";

    $stmt = $conn->prepare($query);
    $types = str_repeat("i", count($params));
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()){
        $report[] = $row;
    }
    $stmt->close();
}
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Monthly Attendance Report</h2>

    <!-- Employee and Month Selection Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="attendance_report.php" class="row g-3">
                <div class="col-md-4">
                    <select name="employee_id" class="form-control" required>
                        <option value="all">All Employees</option>
                        <?php while($emp = $employees_result->fetch_assoc()): ?>
                            <option value="<?= $emp['id'] ?>"><?= $emp['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="month" class="form-control" placeholder="Month (1-12)" min="1" max="12" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="year" class="form-control" placeholder="Year" min="2000" max="2100" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="generate_report" class="btn btn-success w-100">Generate</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Report table-->
    <?php if(!empty($report)): ?>
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Employee</th>
                            <th>Total Present</th>
                            <th>Total Absent</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($report as $r): ?>
                            <tr>
                                <td><?= $r['employee_name'] ?></td>
                                <td><?= $r['total_present'] ?></td>
                                <td><?= $r['total_absent'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>
