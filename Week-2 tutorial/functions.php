
<?php

// Exercise 12: Function to format price
function formatPrice($price) {
    return "Rs. " . $price;
}


// Exercise 13: Function to get products under a price
function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, function($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });
}

?>
