<?php
session_start();
include "config/db.php";

// Check administrator authority
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center text-dark">Admin Leave Management</h2>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead style="background-color: #b0b0b0; color: #000;">
                <tr>
                    <th>#</th>
                    <th>Employee</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Type</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $leaves = $conn->query("SELECT l.*, e.name AS employee_name FROM leaves l JOIN employees e ON l.employee_id = e.id ORDER BY l.id DESC");
                $counter = 1;
                while($row = $leaves->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $counter++ ?></td>
                    <td><?= htmlspecialchars($row['employee_name']) ?></td>
                    <td><?= htmlspecialchars($row['start_date']) ?></td>
                    <td><?= htmlspecialchars($row['end_date']) ?></td>
                    <td><?= htmlspecialchars($row['leave_type']) ?></td>
                    <td><?= htmlspecialchars($row['reason']) ?></td>
                    <td>
                        <?php if($row['status'] == 'Pending'): ?>
                            <span class="badge bg-secondary">Pending</span>
                        <?php elseif($row['status'] == 'Approved'): ?>
                            <span class="badge bg-success">Approved</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($row['status'] == 'Pending'): ?>
                            <a href="process_leave.php?id=<?= $row['id'] ?>&action=approve" class="btn btn-success btn-sm mb-1 w-100">Approve</a>
                            <a href="process_leave.php?id=<?= $row['id'] ?>&action=reject" class="btn btn-danger btn-sm w-100">Reject</a>
                        <?php else: ?>
                            <span class="text-muted">Done</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.navbar {
    background-color: #323232ff !important;
}
.table th, .table td {
    vertical-align: middle;
    word-wrap: break-word;
}
.badge {
    font-size: 0.9rem;
}
.btn {
    font-size: 0.9rem;
}
@media (max-width: 1200px) {
    .table th, .table td {
        font-size: 0.9rem;
    }
}

@media (max-width: 768px) {
    .table th, .table td {
        font-size: 0.85rem;
        padding: 0.4rem;
    }
    h2 {
        font-size: 1.5rem;
    }
    .btn {
        font-size: 0.8rem;
        padding: 0.35rem 0.5rem;
    }
}

@media (max-width: 576px) {
    .table th, .table td {
        font-size: 0.8rem;
        padding: 0.3rem;
    }
    h2 {
        font-size: 1.2rem;
    }
    .btn {
        font-size: 0.75rem;
        padding: 0.3rem 0.4rem;
    }
}
</style>

<?php include "includes/footer.php"; ?>
