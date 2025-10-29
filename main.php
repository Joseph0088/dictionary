<?php

$result = htmlspecialchars($_POST["search"]);
$i=0;

for($i;$i<100;$i++){
    echo $i;
    echo ' .';
    echo $result;
    echo '<br>';
}

?>

