
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>

<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php

    // Load functions.php
    require_once "functions.php";


    // =====================================
    // EXERCISE 1: Indexed Array
    // =====================================

    echo "<h2>Exercise 1: Product Categories</h2>";

    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    foreach ($categories as $category) {
        echo $category . "<br>";
    }


    // =====================================
    // EXERCISE 2: Associative Array
    // =====================================

    echo "<h2>Exercise 2: Single Product</h2>";

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "Name: " . $product["name"] . "<br>";
    echo "Price: " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";


    // =====================================
    // EXERCISE 3: Multi-dimensional Array
    // =====================================

    echo "<h2>Exercise 3: Product Catalogue</h2>";

    $products = [
        [
            "id" => 101,
            "name" => "Wireless Mouse",
            "category" => "Accessories",
            "price" => 850,
            "stock" => 12
        ],
        [
            "id" => 102,
            "name" => "USB-C Cable",
            "category" => "Accessories",
            "price" => 350,
            "stock" => 25
        ],
        [
            "id" => 103,
            "name" => "Laptop",
            "category" => "Laptops",
            "price" => 75000,
            "stock" => 5
        ],
        [
            "id" => 104,
            "name" => "Headphones",
            "category" => "Audio",
            "price" => 1200,
            "stock" => 0
        ],
        [
            "id" => 105,
            "name" => "Smartphone",
            "category" => "Phones",
            "price" => 45000,
            "stock" => 8
        ]
    ];

    echo "<pre>";
    print_r($products);
    echo "</pre>";


    // =====================================
    // EXERCISE 4: Display Product List
    // =====================================

    echo "<h2>Exercise 4: Product List</h2>";

    foreach ($products as $item) {
        echo "Name: " . $item["name"] . "<br>";
        echo "Category: " . $item["category"] . "<br>";
        echo "Price: " . $item["price"] . "<br>";
        echo "Stock: " . $item["stock"] . "<br>";
        echo "<hr>";
    }


    // =====================================
    // EXERCISE 5: array_filter()
    // Products with price greater than 500
    // =====================================

    echo "<h2>Exercise 5: Products Above Rs. 500</h2>";

    $expensiveProducts = array_filter($products, function($item) {
        return $item["price"] > 500;
    });

    foreach ($expensiveProducts as $item) {
        echo $item["name"] . " - Rs. " . $item["price"] . "<br>";
    }


    // =====================================
    // EXERCISE 6: Stock Below 10
    // =====================================

    echo "<h2>Exercise 6: Products with Stock Below 10</h2>";

    $lowStockProducts = array_filter($products, function($item) {
        return $item["stock"] < 10;
    });

    foreach ($lowStockProducts as $item) {
        echo $item["name"] . " - Stock: " . $item["stock"] . "<br>";
    }


    // =====================================
    // EXERCISE 7: array_map()
    // Get all product names
    // =====================================

    echo "<h2>Exercise 7: Product Names</h2>";

    $productNames = array_map(function($item) {
        return $item["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo $name . "<br>";
    }


    // =====================================
    // EXERCISE 8: Product Display Strings
    // =====================================

    echo "<h2>Exercise 8: Product Display Strings</h2>";

    $productDetails = array_map(function($item) {
        return $item["name"] . " - Rs. " . $item["price"];
    }, $products);

    foreach ($productDetails as $details) {
        echo $details . "<br>";
    }


    // =====================================
    // EXERCISE 9: array_reduce()
    // Calculate total stock value
    // =====================================

    echo "<h2>Exercise 9: Total Stock Value</h2>";

    $totalValue = array_reduce($products, function($total, $item) {
        return $total + ($item["price"] * $item["stock"]);
    }, 0);

    echo "Total Stock Value: Rs. " . $totalValue . "<br>";


    // =====================================
    // EXERCISE 10: Count Available Products
    // =====================================

    echo "<h2>Exercise 10: Available Products Count</h2>";

    $availableCount = array_reduce($products, function($count, $item) {
        if ($item["stock"] > 0) {
            return $count + 1;
        }

        return $count;
    }, 0);

    echo "Available Products: " . $availableCount . "<br>";


    // =====================================
    // EXERCISE 11: array_reverse()
    // =====================================

    echo "<h2>Exercise 11: Reversed Product Catalogue</h2>";

    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $item) {
        echo $item["name"] . "<br>";
    }


    // =====================================
    // EXERCISE 12: formatPrice()
    // =====================================

    echo "<h2>Exercise 12: Format Price</h2>";

    foreach ($products as $item) {
        echo $item["name"] . " - " .
             formatPrice($item["price"]) . "<br>";
    }


    // =====================================
    // EXERCISE 13: getProductsUnderPrice()
    // =====================================

    echo "<h2>Exercise 13: Products Under Rs. 1000</h2>";

    $affordableProducts = getProductsUnderPrice($products, 1000);

    foreach ($affordableProducts as $item) {
        echo $item["name"] . " - " .
             formatPrice($item["price"]) . "<br>";
    }

    ?>

</body>
</html>
