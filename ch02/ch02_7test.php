<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>九九乘法表</title>
</head>

<body>  
    <thead>
        <tr>
            <?php for ($i = 1; $1 <=9; $i++);?>
        
        <th><?=$i?></th>
        <?php endfor;?>
        </tr>
    </thead>  
   <tbody>
    <?php for ($i = 1; $i <=9; $i++):?>
        <tr>
            <td><?=$i?></td>
            <?php for ($j = 1; $j <= 9; $j++):?>
                <td><?=$i?>X<?=$j?>=<?=$i*$j?></td>
                <?php endfor;?>
        </tr>
                <?php endfor;?>
   </tbody>
</body>
</html>
