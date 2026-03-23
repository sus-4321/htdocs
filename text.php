<!DOCTYPE html>
<html>
<body>

    <h1>我的第一張網頁</h1>

    <?php
        echo "Hello! 這是用 PHP 跑出來的文字php<br>\n".
		"這是第一php第二列<br>\n"; 
    ?>
	<?php
	echo 6+6;
	?>
	<?php
    // 1. 使用「陣列」一次儲存多本書的資料
    $books = [
        ["name" => "PHP 開發實戰", "price" => 350],
        ["name" => "MySQL 資料庫入門", "price" => 280],
        ["name" => "HTML/CSS 快速上手", "price" => 200]
    ];
?>

<table border="1">
    <tr>
        <th>書名</th>
        <th>價格</th>
    </tr>
    <?php
        // 2. 使用 foreach 迴圈自動跑過每一本書
        foreach ($books as $book) {
            echo "<tr>";
            echo "<td>" . $book["name"] . "</td>";
            echo "<td>" . $book["price"] . "</td>";
            echo "</tr>";
        }
    ?>
	
</table>
	<?php
// 1. 定義一個「書」的藍圖 (Class)
class Book {
    public $name;
    public $price;

    // 建構子：當我們建立這本書時，自動設定名稱跟價格
    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }

    // 顯示資訊的函數
    public function showInfo() {
        return "<tr><td>{$this->name}</td><td>{$this->price}</td></tr>";
    }
}

// 2. 建立「物件」(將藍圖實體化)
$book1 = new Book("PHP 開發實戰", 350);
$book2 = new Book("MySQL 資料庫入門", 280);
?>

<table border="1">
    <tr><th>書名</th><th>價格</th></tr>
    <?= $book1->showInfo() ?>
    <?= $book2->showInfo() ?>
</table>
<p>
	<?php
	$rr="php變數與應用";
	$quantity=3;
	$price=6;
	$ii = $quantity + $price;
	echo $ii;
	?>

	<?php
	$rr="php變數與應用";
	$mm=10;
	$cc=6;
	$dd=false;
	$sum=$mm+$cc;

	echo '$rr='.$sum;
	?>
</p>
<p>
	float(22.3)
	<br>mull
	<br>string(6)"字串"
</p>
<p>100 $num</p>
<p>string(3) "100"
	<br>int(100)
</p>
<p>圓周率=3.1416 <br></p>
<p>$d=130 <br>$e=30  <br>$f=100 <br>$g=4 <br> $h=51 <br> $i=19</p>

<?php
	$scoress=[
		"國文"=>90,
		"英文"=>80,
		"數學"=>70
	];
	$total = array_sum($scoress);
	$average = $total/count($scoress);?>
	<table border="1">
		<tr>
			<th>考試科目</th>
			<th>分數</th>
		</tr>
		<?php foreach ($scoress as $subject => $score): ?>
			<tr>
				<td><?= $subject /></td>
				<td><?= $scord ?></td>
			</tr>
		<?php endforeach; ?>
		<tr>
			<td><strong>總分</strong></td>
			<td><?= $total ?></td>
		</tr>
		<tr>
		<td><strong>平均</td>
		</tr>
	</table>
</body>
<table>
	<tr>
		<th>考試課文</th>
		<th>分數</th>
	</tr>
	
</table>
</html>