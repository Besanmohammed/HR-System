<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['username']) || !isset($_SESSION['employee_id'])){
    header("Location: login.php");
    exit();
}

$employee_id = $_SESSION['employee_id'];
$success = "";

if(isset($_POST['submit_leave'])){
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $leave_type = $_POST['leave_type'];
    $reason = $_POST['reason'];

    $stmt = $conn->prepare("INSERT INTO leaves (employee_id, start_date, end_date, leave_type, reason, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("issss", $employee_id, $start_date, $end_date, $leave_type, $reason);
    $stmt->execute();
    $stmt->close();

    $success = "Leave request submitted successfully!";
}
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Leave Request</h2>

    <?php if($success != ""): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card p-4">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Leave Type</label>
                <select name="leave_type" class="form-control" required>
                    <option value="">Select Type</option>
                    <option value="Annual">Annual</option>
                    <option value="Sick">Sick</option>
                    <option value="Casual">Casual</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Reason</label>
                <textarea name="reason" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" name="submit_leave" class="btn btn-primary">Submit Request</button>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>
