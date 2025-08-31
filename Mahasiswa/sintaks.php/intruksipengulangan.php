<?php
    //perulangan for loop
    for($i = 0; $i <= 4; $i++){
        echo $i;
    }
    echo "<br>";

    // perulangan while loop
    $coba = 1;
    while($coba < 6){
        echo $coba;
        $coba += 1;
    }
    echo"<br>";
    
    // perulangan foreach
    $mobil = ["Toyota","Honda","Mazda"];

    foreach($mobil as $b){
        echo "$b<br>";
    }
    

?>