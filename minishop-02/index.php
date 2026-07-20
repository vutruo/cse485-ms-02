<?php

require_once 'data.php';
require_once 'helpers.php';

$categoryMap = [];

foreach ($categories as $category) {
    $categoryMap[$category['id']] = $category['name'];
}

$categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

$filteredProducts = filterByCategory($products, $categoryId);

$totalInventory = inventoryValue($products);

$found = findProductBySku($products, "MN-02");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>MiniShop 02</title>

<style>

body{
    font-family:Arial;
    margin:40px;
}

table{
    border-collapse:collapse;
    width:900px;
    margin-bottom:30px;
}

th,td{
    border:1px solid black;
    padding:8px;
    text-align:center;
}

th{
    background:#eee;
}

a{
    margin-right:10px;
}

</style>

</head>
<body>

<h2>MiniShop 02</h2>

<p>
<a href="index.php">Tat ca</a>

<a href="?category_id=1">Ban phim</a>

<a href="?category_id=2">Chuot</a>

<a href="?category_id=3">Man hinh</a>
</p>

<table>

<tr>
<th>SKU</th>
<th>Ten</th>
<th>Danh muc</th>
<th>Gia</th>
<th>So luong</th>
<th>Thanh tien</th>
<th>Muc ton</th>
</tr>

<?php
renderProductRows($filteredProducts,$categoryMap);
?>

</table>

<h3>Tong gia tri kho:
<?= number_format($totalInventory,0,',','.') ?>
</h3>

<h3>Quy mo kho:
<?= rankInventory($totalInventory) ?>
</h3>

<h2>Bao cao theo danh muc</h2>

<table>

<tr>
<th>Danh muc</th>
<th>So SP</th>
<th>Tong gia tri</th>
</tr>

<?php

foreach($categories as $category){

    $sum=0;

    foreach($products as $product){

        if($product['category_id']==$category['id']){
            $sum+=lineTotal($product);
        }

    }

?>

<tr>

<td><?= $category['name'] ?></td>

<td><?= countByCategory($products,$category['id']) ?></td>

<td><?= number_format($sum,0,',','.') ?></td>

</tr>

<?php
}
?>

</table>

<h2>Tim theo SKU (MN-02)</h2>

<pre>

<?php

var_dump($found);

?>

</pre>

<!-- MS_EXPECT inventory_value=41380000 rank=Lon -->

</body>
</html>