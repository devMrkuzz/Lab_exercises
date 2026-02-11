<?php

// 1 & 5. Define and populate the products array
$products = [
    ['id' => 'P001', 'name' => 'Laptop', 'unitPrice' => 1200.00],
    ['id' => 'P002', 'name' => 'Mouse', 'unitPrice' => 25.50],
    ['id' => 'P003', 'name' => 'Keyboard', 'unitPrice' => 75.00],
];

/**
 * 2. Calculates the total for a single item type.
 */
function calculateItemTotal(string $productId, int $quantity, array $products): float
{
    foreach ($products as $product) {
        if ($product['id'] === $productId) {
            return $product['unitPrice'] * $quantity;
        }
    }

    // If the product is not found
    echo "Error: Product ID '$productId' not found in inventory.\n";
    return 0.0;
}

// 3 & 6. Define and populate the customer's order items
$orderItems = [
    ['productId' => 'P001', 'quantity' => 1],   // Existing: Laptop
    ['productId' => 'P002', 'quantity' => 2],   // Existing: Mouse
    ['productId' => 'P999', 'quantity' => 5],   // Non-existing ID
    ['productId' => 'P003', 'quantity' => 1],   // Existing: Keyboard
];

/**
 * 4. Iterates through the order to calculate the grand total.
 */
function calculateOrderTotal(array $orderItems, array $products): float
{
    $grandTotal = 0.0;

    foreach ($orderItems as $item) {
        // Call the sub-function to get the price for this specific item
        $subtotal = calculateItemTotal($item['productId'], $item['quantity'], $products);
        $grandTotal += $subtotal;
    }

    return $grandTotal;
}

// 7. Execute and print the result
echo "--- Processing Order ---\n";
$total = calculateOrderTotal($orderItems, $products);

echo "\n------------------------\n";
echo "Final Order Total: $" . number_format($total, 2) . "\n";
echo "------------------------\n";
