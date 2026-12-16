<?php

function formatPrice($amount) {
    return "₱" . number_format($amount, 2);
}

function getTotalItems($products) {
    $total = 0;
    foreach ($products as $product) {
        $total = $total + $product['stock'];
    }
    return $total;
}

function getTotalValue($products) {
    $total = 0;
    foreach ($products as $product) {
        $total = $total + ($product['price'] * $product['stock']);
    }
    return $total;
}

$products = [
    [
        "name" => "Changing Era Controller",
        "category" => "Controller",
        "price" => 4290,
        "stock" => 15,
        "power" => "Changes its glow with every era",
        "color" => "text-purple-400"
    ],
    [
        "name" => "Eras Gaming Console",
        "category" => "Console",
        "price" => 32990,
        "stock" => 8,
        "power" => "Turns every loading screen into different eras",
        "color" => "text-pink-400"
    ],
    [
        "name" => "Era's Mouse",
        "category" => "Mouse",
        "price" => 2795,
        "stock" => 22,
        "power" => "Casts perfect aim for 10 seconds",
        "color" => "text-sky-400"
    ],
    [
        "name" => "Era's Headset",
        "category" => "Audio",
        "price" => 5495,
        "stock" => 0,
        "power" => "Hears secret sounds hidden in the game",
        "color" => "text-yellow-400"
    ],
    [
        "name" => "Symphony of Eras",
        "category" => "Game",
        "price" => 2799,
        "stock" => 5,
        "power" => "Unlocks a new magic song every level",
        "color" => "text-rose-400"
    ],
    [
        "name" => "Friendship Bracelet Controller Grips",
        "category" => "Accessory",
        "price" => 650,
        "stock" => 3,
        "power" => "Boosts teamwork in co-op games",
        "color" => "text-emerald-400"
    ]
];

$pageTitle = "Symphony of Eras Gaming Shop";

require 'header.php';
?>

    <main class="max-w-5xl mx-auto p-6">

        <div class="border-2 border-white p-4 mb-8 text-center">
            <p class="text-lg">Total Available Items: <strong class="text-purple-400"><?php echo getTotalItems($products); ?></strong></p>
            <p class="text-lg">Total Inventory Value: <strong class="text-pink-400"><?php echo formatPrice(getTotalValue($products)); ?></strong></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <?php foreach ($products as $product) { ?>

                <?php
                if ($product['stock'] == 0) {
                    $badgeText = "Out of Stock";
                    $badgeColor = "bg-red-500";
                } elseif ($product['stock'] <= 5) {
                    $badgeText = "Low Stock";
                    $badgeColor = "bg-yellow-500";
                } else {
                    $badgeText = "In Stock";
                    $badgeColor = "bg-green-500";
                }
                ?>

                <div class="bg-black border-2 border-white p-5">
                    <p class="text-sm text-gray-400 uppercase"><?php echo $product['category']; ?></p>
                    <h2 class="text-xl font-bold mb-2"><?php echo $product['name']; ?></h2>
                    <p class="<?php echo $product['color']; ?> italic mb-2"><?php echo $product['power']; ?></p>
                    <p class="text-2xl font-bold mb-2"><?php echo formatPrice($product['price']); ?></p>
                    <p class="mb-3">Stock: <?php echo $product['stock']; ?></p>
                    <span class="<?php echo $badgeColor; ?> text-white text-sm px-3 py-1 rounded-full"><?php echo $badgeText; ?></span>
                </div>

            <?php } ?>

        </div>
    </main>

<?php require 'footer.php'; ?>
