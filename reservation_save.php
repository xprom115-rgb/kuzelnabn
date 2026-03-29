<?php
$date=$_POST['date'];$lane=$_POST['lane'];$duration=$_POST['duration'];$email=$_POST['email'];
$id=uniqid();
file_put_contents('rezervace.csv',"$id;$date;$lane;$duration;$email
",FILE_APPEND);
$cancel="http://yourdomain.cz/cancel.php?id=$id";
mail($email,'Potvrzení rezervace',"Rezervace potvrzena. Storno: $cancel");
mail('kuzelkybn@gmail.com','Nová rezervace',"ID: $id
Datum: $date
Dráha: $lane
Délka: $duration
Email: $email
Storno: $cancel");
echo "Rezervace odeslána.";
?>