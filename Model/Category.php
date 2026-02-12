<?php
declare(strict_types=1);

class Category
{
    private int $id;
    private string $name;
    private ?string $description;


        public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setName(string $name,): void
    {
        $this->name = $name;
    }

    public function setDescription(?string $description = null): void
    {
        $this->description = $description;
    }


    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function __toString(): string
    {
        return "Category: {$this->name}";
    }
}
