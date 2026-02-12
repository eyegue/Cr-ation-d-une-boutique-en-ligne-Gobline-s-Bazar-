<?php
declare(strict_types=1);

class Cart
{
    
    private array $items = [];

    private ?Customer $customer = null;

    public function setCustomer(Customer $customer): void
    {
        $this->customer = $customer;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function addProduct(Product $product, int $quantity = 1): void
    {
        if ($quantity <= 0) throw new InvalidArgumentException("Quantity must be positive");

        $id = $product->getId();
        $current = $this->items[$id]['quantity'] ?? 0;
        $newQty = $current + $quantity;

        if ($newQty > $product->getStock()) {
            throw new RuntimeException("Cannot add {$newQty} of {$product->getName()} (stock: {$product->getStock()})");
        }

        $this->items[$id] = ['product' => $product, 'quantity' => $newQty];
    }

    public function removeProduct(Product $product): void
    {
        unset($this->items[$product->getId()]);
    }

    public function updateQuantity(Product $product, int $quantity): void
    {
        if ($quantity < 0) throw new InvalidArgumentException("Quantity cannot be negative");

        $id = $product->getId();

        if ($quantity === 0) {
            unset($this->items[$id]);
            return;
        }

        if ($quantity > $product->getStock()) {
            throw new RuntimeException("Cannot set {$quantity} of {$product->getName()} (stock: {$product->getStock()})");
        }

        $this->items[$id] = ['product' => $product, 'quantity' => $quantity];
    }

    public function getTotal(): float
    {
        $total = 0.0;
        foreach ($this->items as $row) {
            $total += $row['product']->getPrice() * $row['quantity'];
        }
        return $total;
    }

    
    public function getItems(): array
    {
        $simple = [];
        foreach ($this->items as $id => $row) {
            $simple[$id] = $row['quantity'];
        }
        return $simple;
    }

    
    public function getItemsDetailed(): array
    {
        return $this->items;
    }

    public function clear(): void
    {
        $this->items = [];
    }
}
