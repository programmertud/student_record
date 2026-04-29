<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
check_auth();

$page_title = 'Add Student';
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
    
    // File upload
    $photo_path = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "../uploads/";
        $file_ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        $filename = $student_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo_path = "uploads/" . $filename;
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO students (student_id, fullname, course, year_level, section, address, contact_number, gpa, photo_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute(array($student_id, $fullname, $course, $year_level, $section, $address, $contact, $gpa, $photo_path));
        $success = 'Student record added successfully!';
    } catch (PDOException $e) {
        $error = 'Error adding student: ' . $e->getMessage();
    }
}

require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-0">
                <h4 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Register New Student</h4>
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
                            <input type="text" name="student_id" class="form-control" required placeholder="e.g. 2024-0001">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="fullname" class="form-control" required placeholder="Last Name, First Name M.I.">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold">Course</label>
                            <select name="course" class="form-select" required>
                                <option value="">Select Course</option>
                                <option value="BSIT">BSIT</option>
                                <option value="BSCS">BSCS</option>
                                <option value="BSCrim">BSCrim</option>
                                <option value="BSED">BSED</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold">Year Level</label>
                            <select name="year_level" class="form-select" required>
                                <option value="">Select Year</option>
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="4th Year">4th Year</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold">Section</label>
                            <input type="text" name="section" class="form-control" required placeholder="e.g. A">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Address</label>
                        <textarea name="address" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Contact Number</label>
                            <input type="text" name="contact" class="form-control">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small fw-bold">Current GPA</label>
                            <input type="number" step="0.01" name="gpa" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small fw-bold">Profile Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 py-2"><i class="bi bi-save me-1"></i> Save Student</button>
                        <a href="view_students.php" class="btn btn-light px-4 py-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
