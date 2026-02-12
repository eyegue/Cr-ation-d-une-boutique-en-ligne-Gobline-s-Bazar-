<?php

class OrderItem
{
    private Product $product;
    private int $quantity;
    private float $priceAtPurchase;

    public function __construct(Product $product, int $quantity, float $priceAtPurchase)
    {
        if ($quantity <= 0) throw new InvalidArgumentException("Quantity must be positive");
        if ($priceAtPurchase < 0) throw new InvalidArgumentException("Price cannot be negative");

        $this->product = $product;
        $this->quantity = $quantity;
        $this->priceAtPurchase = $priceAtPurchase;
    }

    public function getProduct(): Product { return $this->product; }
    public function getQuantity(): int { return $this->quantity; }
    public function getPriceAtPurchase(): float { return $this->priceAtPurchase; }

    public function getLineTotal(): float
    {
        return $this->priceAtPurchase * $this->quantity;
    }
}
