<!DOCTYPE html>
<html lang="zh-TW">
<head>
<meta charset="utf-8"/>
<title>ch02_7.php</title>
</head>
<body>
<p>
<?php
$chinese= 90;
$math= 80;
$english= 75;

$sum= $chinese+$math+$english;
$avg= $sum/3;
 ?>
</p>

<hr/>

</body>

<table border="1">
    <tr>
   <td style="width:250px;">國文</td>
   <td style="width:250px;"><?=$chinese?></td> 
</tr>
<tr>
   <td style="width:250px;">數學</td>
   <td style="width:250px;"><?=$math?></td> 
</tr>
<tr>
   <td style="width:250px;">英文</td>
   <td style="width:250px;"><?=$english?></td> 
</tr>
<tr>
   <td style="width:250px;">總分</td>
   <td style="width:250px;"><?=$sum?></td> 
</tr>
<tr>
   <td style="width:250px;">平均</td>
   <td style="width:250px;"><?=$avg?></td> 
</tr>
></table>
</html>