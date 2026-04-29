<?php
// reset_db.php
$db_file = 'data/database.db';

if (file_exists($db_file)) {
    if (unlink($db_file)) {
        echo "<h2 style='color: green;'>Database deleted successfully!</h2>";
        echo "<p>Go to <a href='index.php'>Login Page</a>.</p>";
    } else {
        echo "<h2 style='color: red;'>Error: Could not delete database file.</h2>";
        echo "<p>Please close any program (like a database browser) that might be using the file and try again.</p>";
    }
} else {
    echo "<h2>Database file not found. It might have been deleted already.</h2>";
    echo "<p>Go to <a href='index.php'>Login Page</a></p>";
}
?>
