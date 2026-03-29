<?php
$id=$_GET['id'];
$lines=file('rezervace.csv');
$out='';
foreach($lines as $l){if(strpos($l,$id)!==0)$out.=$l;}
file_put_contents('rezervace.csv',$out);
echo "Rezervace zrušena.";
?>