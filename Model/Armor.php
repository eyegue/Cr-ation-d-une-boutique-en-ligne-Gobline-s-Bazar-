<?php
declare(strict_types=1);

class Armor extends Product
{
    private int $defense;
    private string $size;

    public function __construct(
        int $id,
        string $name,
        float $price,
        Category $category,
        int $stock,
        int $defense,
        string $size
    ) {
        parent::__construct($id, $name, $price, $category, $stock);

        if ($defense < 0) throw new InvalidArgumentException("La défense ne peut pas être négative");
        if (trim($size) === '') throw new InvalidArgumentException("La taille ne peut pas être vide.");

        $this->defense = $defense;
        $this->size = $size;
    }

    public function __toString(): string
    {
        return parent::__toString() . " | Armor: {$this->defense} def, size {$this->size}";
    }
}
