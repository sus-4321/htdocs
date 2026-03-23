<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch03_4.php</title>
</head>
<body>
<?php 
    $ar=array(
        "car"=>"汽車",
        "airplane"=>"飛機",
        "ship"=>"船"
        );

    foreach ($ar as $name=>$values){
        print $name."=>".$values."<br>";
    }    
?>
</body>
</html>