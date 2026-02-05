<?php
function calculateSalary($sacks, $shift){
    $rate = ($shift=='Day') ? 140 : 170;
    return $sacks * $rate;
}
?>
