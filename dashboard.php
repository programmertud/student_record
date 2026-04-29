<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
check_auth();

$page_title = 'Dashboard';

// Fetch Statistics
$total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_courses = $pdo->query("SELECT COUNT(DISTINCT course) FROM students")->fetchColumn();
$total_sections = $pdo->query("SELECT COUNT(DISTINCT section) FROM students")->fetchColumn();

// Fetch recently added students
$recent_students = $pdo->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Course distribution for Chart
$course_stats = $pdo->query("SELECT course, COUNT(*) as count FROM students GROUP BY course")->fetchAll();
$labels = array();
$data = array();
foreach($course_stats as $stat) {
    $labels[] = $stat['course'];
    $data[] = $stat['count'];
}

require_once 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-4 border-0">
            <div class="stat-card-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-people"></i>
            </div>
            <h6 class="text-secondary text-uppercase small fw-bold">Total Students</h6>
            <h2 class="mb-0 fw-bold"><?php echo $total_students; ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 border-0">
            <div class="stat-card-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-book"></i>
            </div>
            <h6 class="text-secondary text-uppercase small fw-bold">Total Courses</h6>
            <h2 class="mb-0 fw-bold"><?php echo $total_courses; ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 border-0">
            <div class="stat-card-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-grid-3x3-gap"></i>
            </div>
            <h6 class="text-secondary text-uppercase small fw-bold">Total Sections</h6>
            <h2 class="mb-0 fw-bold"><?php echo $total_sections; ?></h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title fw-bold">Recently Added Students</h5>
            </div>
            <div class="card-body px-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Course</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_students as $s): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark"><?php echo $s['student_id']; ?></span></td>
                                <td><?php echo $s['fullname']; ?></td>
                                <td><?php echo $s['course']; ?></td>
                                <td>
                                    <a href="students/view_student.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($recent_students)): ?>
                                <tr><td colspan="4" class="text-center py-4">No students found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title fw-bold">Course Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="courseChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('courseChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                data: <?php echo json_encode($data); ?>,
                backgroundColor: ['#4361ee', '#3f37c9', '#4cc9f0', '#4895ef', '#560bad', '#b5179e'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
