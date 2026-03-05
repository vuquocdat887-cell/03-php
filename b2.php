<?php
$carts = [
    ["id" => 1, "name" => "Rau củ sạch 1", "image" => "1.png", "price" => 150000, "quantity" => 2],
    ["id" => 2, "name" => "Rau củ sạch 2", "image" => "1.png", "price" => 180000, "quantity" => 3],
    ["id" => 3, "name" => "Rau củ sạch 3", "image" => "1.png", "price" => 100000, "quantity" => 5],
    ["id" => 4, "name" => "Rau củ sạch 4", "image" => "1.png", "price" => 120000, "quantity" => 9],
];

$totalQuantity = 0;
$totalPrice = 0;
?>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Sub Total</th>
    </tr>

    <?php foreach ($carts as $cart) {
        $subTotal = $cart['price'] * $cart['quantity'];
        $totalQuantity += $cart['quantity'];
        $totalPrice += $subTotal;
    ?>
        <tr>
            <td><?= $cart['id'] ?></td>
            <td><img src="<?= $cart['image'] ?>" width="50"></td>
            <td><?= $cart['name'] ?></td>
            <td><?= number_format($cart['price']) ?> đ</td>
            <td><?= $cart['quantity'] ?></td>
            <td><?= number_format($subTotal) ?> đ</td>
        </tr>
    <?php } ?>

    <tr>
        <td colspan="3" style="border-right:none;"></td>
        <td style="border-left:none ;"><b>Total quantity</b></td>
        <td style="border-right:none ;"><?= $totalQuantity ?></td>
        <td style="border-left:none ;"></td>

    </tr>

    <tr>
        <td colspan="3" style="border-right:none ;"></td>
        <td style="border-left:none ;"><b>Total price</b></td>
        <td style="border-right:none ;"><?= number_format($totalPrice) ?> đ</td>
        <td style="border-left:none ;"></td>

    </tr>

</table>