<?php

$file_data = fopen('data.txt', 'r');
if($file_data) {
    echo fgets($file_data);
    fclose($file_data);
}

?>