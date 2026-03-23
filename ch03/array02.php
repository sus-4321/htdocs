<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch03_5.php</title>
</head>
<body>
<?php 
// 先建立每一列一維陣列
$row0=array("s101","小明");
$row1=array("s102","小花");
$row2=array("s103","小明");
$row3=array("s105","小叮噹");
//建立二維陣列$inf
$inf = array($row0, $row1, $row2, $row3);

print '$inf[3][1]='.$inf[3][1]."<br>";
print '$inf[0][0]='.$inf[0][0];
?>
</body>
</html>