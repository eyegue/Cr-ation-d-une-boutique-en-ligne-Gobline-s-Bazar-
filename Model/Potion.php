<?php
declare(strict_types=1);

class Potion extends Product
{
    private string $effect;
    private int $durationMinutes;

    public function __construct(
        int $id,
        string $name,
        float $price,
        Category $category,
        int $stock,
        string $effect,
        int $durationMinutes
    ) {
        parent::__construct($id, $name, $price, $category, $stock);

        if (trim($effect) === '') throw new InvalidArgumentException("L'effet ne peut pas être vide.");
        if ($durationMinutes < 0) throw new InvalidArgumentException("La durée ne peut pas être négative.");

        $this->effect = $effect;
        $this->durationMinutes = $durationMinutes;
    }

    public function __toString(): string
    {
        return parent::__toString() . " | Potion: {$this->effect}, {$this->durationMinutes} min";
    }
}
