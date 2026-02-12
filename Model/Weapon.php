<?php

class Weapon extends Product
{
    private int $damage;
    private string $material;

    public function __construct(
        int $id,
        string $name,
        float $price,
        Category $category,
        int $stock,
        int $damage,
        string $material
    ) {
        parent::__construct($id, $name, $price, $category, $stock);

        if ($damage < 0) throw new InvalidArgumentException("Damage cannot be negative");
        if (trim($material) === '') throw new InvalidArgumentException("Material cannot be empty");

        $this->damage = $damage;
        $this->material = $material;
    }

    public function __toString(): string
    {
        return parent::__toString() . " | Weapon: {$this->damage} dmg, {$this->material}";
    }
}
