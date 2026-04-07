<?php

$data = fopen('catatan.txt', 'a');
$teks = "Teknik Informatika";
fwrite($data, $teks);
fclose($data); 
$isi_data = file_get_contents('catatan.txt');
echo $isi_data;

?>