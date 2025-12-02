<?php

$origanlQArray = array_map(function() {
    return rand(1,20);
}, range(1, 10));

$filteredArray = array_filter($origanlQArray, function($num){
    return $num <10;
});

print_r($origanlQArray);
print_r($filteredArray);
# 3.
// ...
