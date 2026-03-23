<?php

//運算子
$sid = $_POST['sid'];
$english = $_POST['sname'];
$math = $_POST['score'];

if ($score >= 100) {
    $result = "學期成績超高標";
} elseif ($score >= 80) {
    $result = "學期成績高標";
} elseif ($score >= 600) {
    $result = "學期成績中標";
}else {
    $result = "學期成績低標";
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>ch02_16.html</title>
</head>
<body>
    學號:<?=$sid?><br>
    姓名:<?=$sname ?><br>
    <?= $result ?>
</body>

</html>