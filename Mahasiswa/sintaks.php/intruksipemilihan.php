<?php
$nilai = 50;

if ($nilai >= 75) {
    echo "Lebih dari seratus";
} else if($nilai == 75) {
    echo "Nilai 75";
}else{
    echo "kurang dari 75<br>";
}

$nilai2 = 50;
switch($nilai2){
    case 75:
        echo "A";
        break;
    case 50:
        echo "B";
        break;
}

?>
