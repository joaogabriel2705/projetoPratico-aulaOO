<?php

namespace Src;

use DateTime;

class Product
{
    private static int $autoIncrement = 1;

    public function __construct(
        private string $name,
        private float $price,
        private DateTime $created_at = new DateTime(),
        private int $id_product = 0
    ) {
        // ID COM "AUTO_INCREMENT"
        if ($this->id_product === 0) {
            $this->id_product = self::$autoIncrement++;
        }

    }

    public function getIdProduct(): int
    {
        return $this->id_product;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getCreatedAt(): string
    {
        return $this->created_at->format('d/m/Y H:i:s');
    }
}
