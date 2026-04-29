<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
check_auth();

if (!isset($_GET['id'])) redirect('view_students.php');

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute(array($_GET['id']));
$student = $stmt->fetch();

if (!$student) redirect('view_students.php');

$page_title = 'Student Profile - ' . $student['fullname'];
require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card text-center mb-4">
            <div class="card-body py-5">
                <?php if ($student['photo_path']): ?>
                    <img src="../<?php echo $student['photo_path']; ?>" class="rounded-circle shadow-sm mb-3" width="150" height="150" style="object-fit: cover;">
                <?php else: ?>
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($student['fullname']); ?>&size=150&background=random" class="rounded-circle mb-3 shadow-sm">
                <?php endif; ?>
                <h4 class="fw-bold mb-1"><?php echo $student['fullname']; ?></h4>
                <p class="text-secondary"><?php echo $student['course']; ?> - <?php echo $student['year_level']; ?></p>
                <div class="badge bg-light text-primary px-3 py-2">ID: <?php echo $student['student_id']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold m-0">Information Details</h5>
            </div>
            <div class="card-body px-4">
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary small fw-bold">SECTION</div>
                    <div class="col-sm-8"><?php echo $student['section']; ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary small fw-bold">CONTACT NUMBER</div>
                    <div class="col-sm-8"><?php echo $student['contact_number'] ?: 'N/A'; ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary small fw-bold">HOME ADDRESS</div>
                    <div class="col-sm-8"><?php echo $student['address'] ?: 'N/A'; ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary small fw-bold">DATE REGISTERED</div>
                    <div class="col-sm-8"><?php echo date('F j, Y', strtotime($student['created_at'])); ?></div>
                </div>
                <hr class="my-4 opacity-10">
                <div class="d-flex gap-2">
                    <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-warning px-4"><i class="bi bi-pencil me-1"></i> Edit</a>
                    <a href="view_students.php" class="btn btn-light px-4">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
