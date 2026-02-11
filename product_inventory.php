<?php

class Product
{
    // 1. Private properties (Encapsulation)
    private string $id;
    private string $name;
    private float $price;
    private int $stock;

    // 2. Constructor with validation logic
    public function __construct(string $id, string $name, float $price, int $stock)
    {
        $this->id = $id;
        $this->name = $name;

        $this->price = ($price > 0) ? $price : 0.01;

        $this->stock = ($stock >= 0) ? $stock : 0;
    }

    // 3. Getter methods
    public function getId(): string
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getPrice(): float
    {
        return $this->price;
    }
    public function getStock(): int
    {
        return $this->stock;
    }

    public function increaseStock(int $quantity): void
    {
        if ($quantity > 0) {
            $this->stock += $quantity;
            echo "Added $quantity units to {$this->name}.\n";
        }
    }

    public function decreaseStock(int $quantity): int
    {
        if ($quantity <= 0) return 0;

        if ($quantity > $this->stock) {
            $actualRemoved = $this->stock;
            $this->stock = 0;
            echo "Warning: Not enough stock for {$this->name}. Removed remaining $actualRemoved units.\n";
            return $actualRemoved;
        }

        $this->stock -= $quantity;
        echo "Removed $quantity units from {$this->name}.\n";
        return $quantity;
    }
}


// Create Product objects
$p1 = new Product("PROD001", "Gaming Laptop", 1200.50, 10);
$p2 = new Product("PROD002", "Wireless Mouse", -5.00, -2); // validation tesf

echo "--- Initial Inventory ---\n";
echo "Product: " . $p1->getName() . " | Price: $" . $p1->getPrice() . " | Stock: " . $p1->getStock() . "\n";
echo "Product: " . $p2->getName() . " | Price: $" . $p2->getPrice() . " | Stock: " . $p2->getStock() . " (Defaults applied)\n\n";

// Demonstrate Stock Changes
echo "--- Updating Stock ---\n";
$p1->increaseStock(5);
$p1->decreaseStock(3);
echo "New Stock for " . $p1->getName() . ": " . $p1->getStock() . "\n\n";

echo "--- Testing Over-draw ---\n";
$removed = $p2->decreaseStock(10); // Attempting to remove more than exists (0)
echo "Actual quantity removed from Mouse: $removed\n";
echo "Final Stock for " . $p2->getName() . ": " . $p2->getStock() . "\n";
