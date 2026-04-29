<?php
// includes/functions.php - Core utility functions

/**
 * Redirect to a specific page
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Check if admin is logged in
 */
function check_auth() {
    if (!isset($_SESSION['admin_id'])) {
        redirect('login.php');
    }
}

/**
 * Sanitize input
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Recursive display of student records (demonstrating recursion)
 */
function recursive_display($students, $index = 0) {
    if ($index >= count($students)) {
        return "";
    }
    
    $student = $students[$index];
    $html = "<tr>
                <td>{$student['student_id']}</td>
                <td>{$student['fullname']}</td>
                <td>{$student['course']}</td>
                <td>{$student['year_level']}</td>
                <td>{$student['section']}</td>
                <td><span class='badge bg-info bg-opacity-10 text-info'>{$student['gpa']}</span></td>
                <td>
                    <a href='view_student.php?id={$student['id']}' class='btn btn-sm btn-info'><i class='bi bi-eye'></i></a>
                    <a href='edit_student.php?id={$student['id']}' class='btn btn-sm btn-warning'><i class='bi bi-pencil'></i></a>
                    <button onclick='confirmDelete({$student['id']})' class='btn btn-sm btn-danger'><i class='bi bi-trash'></i></a>
                </td>
             </tr>";
             
    return $html . recursive_display($students, $index + 1);
}

/**
 * Recursive grouping by section
 */
function recursive_group_by_section($students, $result = array()) {
    if (empty($students)) {
        return $result;
    }
    
    $student = array_shift($students);
    $section = $student['section'];
    
    if (!isset($result[$section])) {
        $result[$section] = array();
    }
    
    $result[$section][] = $student;
    
    return recursive_group_by_section($students, $result);
}

/**
 * CSV Processing: Export students
 */
function export_to_csv($students, $filename = 'exports/students_export.csv') {
    $fp = fopen(__DIR__ . '/../' . $filename, 'w');
    
    // Header
    fputcsv($fp, array('ID', 'Student ID', 'Full Name', 'Course', 'Year', 'Section', 'Address', 'Contact'));
    
    foreach ($students as $student) {
        fputcsv($fp, array(
            $student['id'],
            $student['student_id'],
            $student['fullname'],
            $student['course'],
            $student['year_level'],
            $student['section'],
            $student['address'],
            $student['contact_number']
        ));
    }
    
    fclose($fp);
    return $filename;
}

/**
 * CSV Processing: Import students
 */
function import_from_csv($file_path, $pdo) {
    if (!file_exists($file_path)) return false;
    
    $handle = fopen($file_path, "r");
    $header = fgetcsv($handle); // Skip header
    
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO students (student_id, fullname, course, year_level, section, address, contact_number) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $count = 0;
    while (($data = fgetcsv($handle)) !== FALSE) {
        $stmt->execute(array($data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[7]));
        $count++;
    }
    
    fclose($handle);
    return $count;
}

/**
 * Module 4: Recursive GPA average calculation
 */
function recursive_average_gpa($students, $index = 0, $total = 0) {
    if (empty($students)) return 0;
    if ($index >= count($students)) {
        return $total / count($students);
    }
    return recursive_average_gpa($students, $index + 1, $total + floatval($students[$index]['gpa']));
}
?>
