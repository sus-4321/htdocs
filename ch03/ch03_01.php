<?php
$dt = date("H");
if ($dt > 0 && $dt < 12) {
    $strDT = "좋은 아침";
    $img = "img/anton.jpg";
} 
elseif ($dt > 12 && $dt <= 18) {
    $strDT = "안녕하세요";
    $img = "img/wonbin.jpg";
} else 
{
    $strDT = "잘 자요";
    $img = "img/riize團.jpg";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>時間網站</title>
</head>

<body>
    <Table border=1>
        <tr>
            <td>現在server時間:</td>
            <td><?= date("F j,Y,g:i A") ?></td>
            
        </tr>
        <tr>
            <td colspan="1">
                <h1><?= $strDT."안녕하세요!!" ?></h1> </td></tr>
    <tr>
        <td colspan="2">
            <img src="<?= $img ?>" width="400">
            </td>
    </tr>    
    </Table>
   
</body>

</html>
