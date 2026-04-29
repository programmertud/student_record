<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
check_auth();

if (!isset($_GET['id'])) redirect('view_students.php');

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute(array($_GET['id']));
$student = $stmt->fetch();

if (!$student) redirect('view_students.php');

$page_title = 'Edit Student';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = sanitize($_POST['student_id']);
    $fullname = sanitize($_POST['fullname']);
    $course = sanitize($_POST['course']);
    $year_level = sanitize($_POST['year_level']);
    $section = sanitize($_POST['section']);
    $address = sanitize($_POST['address']);
    $contact = sanitize($_POST['contact']);
    $gpa = floatval($_POST['gpa']);
    
    // File upload logic
    $photo_path = $student['photo_path'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "../uploads/";
        $file_ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        $filename = $student_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            // Delete old photo
            if ($photo_path && file_exists(__DIR__ . '/../' . $photo_path)) {
                unlink(__DIR__ . '/../' . $photo_path);
            }
            $photo_path = "uploads/" . $filename;
        }
    }

    try {
        $stmt = $pdo->prepare("UPDATE students SET student_id=?, fullname=?, course=?, year_level=?, section=?, address=?, contact_number=?, gpa=?, photo_path=? WHERE id=?");
        $stmt->execute(array($student_id, $fullname, $course, $year_level, $section, $address, $contact, $gpa, $photo_path, $student['id']));
        $success = 'Student record updated successfully!';
        
        // Refresh student data
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute(array($student['id']));
        $student = $stmt->fetch();
    } catch (PDOException $e) {
        $error = 'Error updating student: ' . $e->getMessage();
    }
}

require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-0">
                <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Student Profile</h4>
            </div>
            <div class="card-body p-4">
                <?php if($success): ?>
                    <div class="alert alert-success border-0 shadow-sm"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert alert-danger border-0 shadow-sm"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Student ID</label>
                            <input type="text" name="student_id" class="form-control" value="<?php echo $student['student_id']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="fullname" class="form-control" value="<?php echo $student['fullname']; ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold">Course</label>
                            <select name="course" class="form-select" required>
                                <option value="BSIT" <?php echo $student['course'] == 'BSIT' ? 'selected' : ''; ?>>BSIT</option>
                                <option value="BSCS" <?php echo $student['course'] == 'BSCS' ? 'selected' : ''; ?>>BSCS</option>
                                <option value="BSCrim" <?php echo $student['course'] == 'BSCrim' ? 'selected' : ''; ?>>BSCrim</option>
                                <option value="BSED" <?php echo $student['course'] == 'BSED' ? 'selected' : ''; ?>>BSED</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold">Year Level</label>
                            <select name="year_level" class="form-select" required>
                                <option value="1st Year" <?php echo $student['year_level'] == '1st Year' ? 'selected' : ''; ?>>1st Year</option>
                                <option value="2nd Year" <?php echo $student['year_level'] == '2nd Year' ? 'selected' : ''; ?>>2nd Year</option>
                                <option value="3rd Year" <?php echo $student['year_level'] == '3rd Year' ? 'selected' : ''; ?>>3rd Year</option>
                                <option value="4th Year" <?php echo $student['year_level'] == '4th Year' ? 'selected' : ''; ?>>4th Year</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold">Section</label>
                            <input type="text" name="section" class="form-control" value="<?php echo $student['section']; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Address</label>
                        <textarea name="address" class="form-control" rows="2"><?php echo $student['address']; ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Contact Number</label>
                            <input type="text" name="contact" class="form-control" value="<?php echo $student['contact_number']; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small fw-bold">Current GPA</label>
                            <input type="number" step="0.01" name="gpa" class="form-control" value="<?php echo $student['gpa']; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small fw-bold">New Photo (Optional)</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 py-2"><i class="bi bi-check2-circle me-1"></i> Update Record</button>
                        <a href="view_students.php" class="btn btn-light px-4 py-2">Back to List</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
