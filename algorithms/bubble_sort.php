<?php
// algorithms/bubble_sort.php

function bubble_sort($array, $column) {
    $n = count($array);
    $start_time = microtime(true);
    
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            $val1 = $array[$j][$column];
            $val2 = $array[$j+1][$column];
            
            $should_swap = is_numeric($val1) && is_numeric($val2) ? ($val1 > $val2) : (strcasecmp($val1, $val2) > 0);
            
            if ($should_swap) {
                $temp = $array[$j];
                $array[$j] = $array[$j + 1];
                $array[$j + 1] = $temp;
            }
        }
    }
    
    $end_time = microtime(true);
    return array(
        'data' => $array,
        'execution_time' => ($end_time - $start_time)
    );
}
?>
