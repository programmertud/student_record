<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
check_auth();

$page_title = 'Generated Reports';

$students = $pdo->query("SELECT * FROM students ORDER BY section, fullname")->fetchAll();

// Use Recursion to group students by section
$grouped_students = recursive_group_by_section($students);

/**
 * Recursive function to generate HTML report parts
 */
function recursive_report_gen($grouped_data, $keys, $index = 0) {
    if ($index >= count($keys)) {
        return "";
    }
    
    $section = $keys[$index];
    $students = $grouped_data[$section];
    
    $html = "<div class='card mb-4 border-0 shadow-sm overflow-hidden'>
                <div class='card-header bg-dark text-white py-3'>
                    <h5 class='mb-0'><i class='bi bi-layers me-2'></i>Section: $section (" . count($students) . " Students)</h5>
                </div>
                <div class='card-body p-0'>
                    <table class='table table-striped align-middle mb-0'>
                        <thead class='table-light'>
                            <tr>
                                <th class='ps-4'>ID</th>
                                <th>Name</th>
                                <th>Course</th>
                                <th class='pe-4'>Contact</th>
                            </tr>
                        </thead>
                        <tbody>";
    
    foreach ($students as $s) {
        $html .= "<tr>
                    <td class='ps-4'>{$s['student_id']}</td>
                    <td>{$s['fullname']}</td>
                    <td>{$s['course']}</td>
                    <td class='pe-4'>{$s['contact_number']}</td>
                  </tr>";
    }
    
    $html .= "</tbody></table></div></div>";
    
    return $html . recursive_report_gen($grouped_data, $keys, $index + 1);
}

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Sectional Reports</h2>
        <p class="text-secondary mb-0">Generated using recursive grouping algorithms.</p>
    </div>
    <button onclick="window.print()" class="btn btn-dark"><i class="bi bi-printer me-1"></i> Print Reports</button>
</div>

<?php 
if (empty($grouped_students)) {
    echo "<div class='alert alert-light text-center py-5 border'>No data available to generate reports.</div>";
} else {
    // Start recursive generation
    $sections = array_keys($grouped_students);
    echo recursive_report_gen($grouped_students, $sections);
}
?>

<style>
    @media print {
        #sidebar, .navbar, .btn, .text-secondary { display: none !important; }
        #content { margin: 0 !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
    }
</style>

<?php require_once '../includes/footer.php'; ?>
