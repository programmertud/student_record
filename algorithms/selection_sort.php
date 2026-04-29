<?php
// algorithms/selection_sort.php

function selection_sort($array, $column) {
    $n = count($array);
    $start_time = microtime(true);
    
    for ($i = 0; $i < $n - 1; $i++) {
        $min_idx = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            $val1 = $array[$j][$column];
            $val2 = $array[$min_idx][$column];
            
            $is_smaller = is_numeric($val1) && is_numeric($val2) ? ($val1 < $val2) : (strcasecmp($val1, $val2) < 0);
            
            if ($is_smaller) {
                $min_idx = $j;
            }
        }
        $temp = $array[$min_idx];
        $array[$min_idx] = $array[$i];
        $array[$i] = $temp;
    }
    
    $end_time = microtime(true);
    return array(
        'data' => $array,
        'execution_time' => ($end_time - $start_time)
    );
}
?>
