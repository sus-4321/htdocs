<?php
session_start();
$err="";
$id="";
$password="";
if (isset($_POST['fid'])) {
    $id=$_POST['fid'];
    $password=$_POST['fpassword'];
    $chkpassword=date("Hi");
    if ($id=="admin" && $password==$chkpassword){
        $_SESSION["sAccount"]="checked";
        header("location: index.php");
    }
    else
        $err ="帳號或密碼錯誤";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <form method="post" action="login.php">
        帳號:<input type ="text" name="fid" size="10" value="<?=$id?>"><br>
        密碼:<input type ="password" name="fpassword" size="10" value="<?=$password?>">
        <input type="submit" value="送出">
    </form>
    <?=$err?>
</body>
</html>