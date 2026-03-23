<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $r=$_GET["r"];
    $sum =0;
    for ($i = 1;$i<=$r;$i=$i+1){
        $sum=$sum+$i;
    }
    echo $sum;
    ?>
</body>
</html>