<?php
$products = [
    ["name" => "Rau củ sạch 1", "image" => "1.png", "price" => 150000, "sale_price" => 0],
    ["name" => "Rau củ sạch 2", "image" => "1.png", "price" => 180000, "sale_price" => 160000],
    ["name" => "Rau củ sạch 3", "image" => "1.png", "price" => 100000, "sale_price" => 90000],
    ["name" => "Rau củ sạch 4", "image" => "1.png", "price" => 120000, "sale_price" => 0],
];
?>

<style>
    .container {
        display: flex;
        gap: 20px
    }

    .card {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
        width: 200px
    }

    .old {
        text-decoration: line-through;
        color: gray;
    }

    .sale {
        color: red;
        font-weight: bold;
    }
</style>

<div class="container">
    <?php foreach ($products as $sp) { ?>
        <div class="card">
            <img src="<?= $sp['image'] ?>" width="120"><br>
            <b><?= $sp['name'] ?></b><br>

            <?php if ($sp['sale_price'] > 0) { ?>
                <span class="old"><?= number_format($sp['price']) ?> đ</span><br>
                <span class="sale"><?= number_format($sp['sale_price']) ?> đ</span>
            <?php } else { ?>
                <span><?= number_format($sp['price']) ?> đ</span>
            <?php } ?>

        </div>
    <?php } ?>
</div>