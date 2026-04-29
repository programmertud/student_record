<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../algorithms/bubble_sort.php';
require_once '../algorithms/selection_sort.php';
require_once '../algorithms/searches.php';
check_auth();

$page_title = 'Student Records';

// Get all students
$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll();

$search_query = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$search_type = isset($_GET['search_type']) ? sanitize($_GET['search_type']) : 'fullname';
$sort_by = isset($_GET['sort_by']) ? sanitize($_GET['sort_by']) : 'fullname';
$sort_algorithm = isset($_GET['algorithm']) ? sanitize($_GET['algorithm']) : 'selection';

$execution_time = 0;

// Apply Searching
if (!empty($search_query)) {
    if ($search_type == 'student_id') {
        // Demonstrate Binary Search for ID
        $students = binary_search($students, $search_query);
    } else {
        // Linear Search for others
        $students = linear_search($students, $search_type, $search_query);
    }
}

// Apply Sorting and Efficiency Comparison
if (!empty($students)) {
    if ($sort_algorithm == 'bubble') {
        $result = bubble_sort($students, $sort_by);
        $students = $result['data'];
        $execution_time = $result['execution_time'];
    } else {
        $result = selection_sort($students, $sort_by);
        $students = $result['data'];
        $execution_time = $result['execution_time'];
    }
}

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Student Management</h2>
    <div>
        <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bi bi-upload me-1"></i> Import CSV
        </button>
        <a href="add_student.php" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Add New Student</a>
        <a href="export.php" class="btn btn-outline-success"><i class="bi bi-download me-1"></i> Export CSV</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label small fw-bold">Search</label>
                <input type="text" name="search" class="form-control" value="<?php echo $search_query; ?>" placeholder="Search keyword...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">By</label>
                <select name="search_type" class="form-select">
                    <option value="fullname" <?php echo $search_type == 'fullname' ? 'selected' : ''; ?>>Name</option>
                    <option value="student_id" <?php echo $search_type == 'student_id' ? 'selected' : ''; ?>>Student ID</option>
                    <option value="course" <?php echo $search_type == 'course' ? 'selected' : ''; ?>>Course</option>
                    <option value="section" <?php echo $search_type == 'section' ? 'selected' : ''; ?>>Section</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Sort By</label>
                <select name="sort_by" class="form-select">
                    <option value="fullname" <?php echo $sort_by == 'fullname' ? 'selected' : ''; ?>>Name</option>
                    <option value="student_id" <?php echo $sort_by == 'student_id' ? 'selected' : ''; ?>>Student ID</option>
                    <option value="course" <?php echo $sort_by == 'course' ? 'selected' : ''; ?>>Course</option>
                    <option value="gpa" <?php echo $sort_by == 'gpa' ? 'selected' : ''; ?>>GPA</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Algorithm</label>
                <select name="algorithm" class="form-select">
                    <option value="selection" <?php echo $sort_algorithm == 'selection' ? 'selected' : ''; ?>>Selection Sort</option>
                    <option value="bubble" <?php echo $sort_algorithm == 'bubble' ? 'selected' : ''; ?>>Bubble Sort</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-dark w-100">Apply Filters</button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-12">
        <div class="card bg-light border-0 shadow-none">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                <span class="small fw-bold text-secondary text-uppercase">
                    <i class="bi bi-calculator me-1"></i> Recursive Analysis
                </span>
                <span class="badge bg-primary fs-6">
                    Class Average GPA: <?php echo number_format(recursive_average_gpa($students), 2); ?>
                </span>
            </div>
        </div>
    </div>
</div>

<?php if ($execution_time > 0): ?>
<div class="alert alert-info py-2 small">
    <i class="bi bi-clock-history me-1"></i> 
    Algorithm Performance: <strong><?php echo ucfirst($sort_algorithm); ?> Sort</strong> executed in <strong><?php echo number_format($execution_time, 6); ?></strong> seconds.
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Student ID</th>
                        <th>Full Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Section</th>
                        <th>GPA</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Using Recursive Function to display records
                    echo recursive_display($students); 
                    ?>
                    <?php if (empty($students)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="import.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Import Student CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">Upload a CSV file with columns: ID, Student ID, Full Name, Course, Year, Section, Address, Contact</p>
                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Start Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
