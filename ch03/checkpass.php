<?php
$id=$_POST['fid'];
$password=$_POST['fpassword'];
$chkpassword=date("Hi");
if ($id=="admin" && $password==$chkpassword)
    header("location: index.php");
else
    $err ="帳號或密碼錯誤";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
<?=$err?>
</body>
</html>
