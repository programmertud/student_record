<?php
// algorithms/searches.php

/**
 * Linear Search - Search by any column
 */
function linear_search($array, $column, $query) {
    $results = array();
    foreach ($array as $item) {
        if (stripos($item[$column], $query) !== false) {
            $results[] = $item;
        }
    }
    return $results;
}

/**
 * Binary Search - Search by ID (Requires array to be sorted by student_id)
 */
function binary_search($array, $query) {
    // First, sort the array by student_id for binary search to work
    usort($array, function($a, $b) {
        return strcmp($a['student_id'], $b['student_id']);
    });
    
    $low = 0;
    $high = count($array) - 1;
    
    while ($low <= $high) {
        $mid = floor(($low + $high) / 2);
        if ($array[$mid]['student_id'] == $query) {
            return array($array[$mid]); // Return as array for consistency
        }
        if ($array[$mid]['student_id'] < $query) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    
    return array(); // Not found
}
?>
