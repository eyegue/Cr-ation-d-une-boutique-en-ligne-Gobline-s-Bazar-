<?php
require_once "Category.php";

class Product {
    private int $id;
    private string $name;
    private float $price;
    private ?Category $category = null;
    private int $stock;


 public function __construct(
    int $id,
    string $name,
    float $price,
    Category $category,
    int $stock = 0
    ) {
        if ($price < 0) {
            throw new InvalidArgumentException("Le prix ne peux pas être negatif");
        }

        if ($stock < 0) {
            throw new InvalidArgumentException("Le stock ne peux pas être negatif");
        }

        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
        $this->stock = $stock;
    }

     public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setName(string $name,): void
    {
        $this->name = $name;
    }

    public function setPrice(string $price): void
    {
        $this->price = $price;
    }

    public function setParent(?Category $category): void
    {
        $this->category = $category;
    }
    public function setStock(int $stock): void
    {
        $this->stock = $stock;
    }


        public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getParent(): ?Category
    {
        return $this->category;
    }
    public function getStock(): int
    {
        return $this->stock;
    }
    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }


    public function reduceStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException("Quantity must be positive");
        }

        if ($quantity > $this->stock) {
            throw new RuntimeException("Not enough stock available");
        }

        $this->stock -= $quantity;
    }

    public function __toString(): string
    {
        return "{$this->name} ({$this->price} gold) - Stock: {$this->stock}";
    }

}