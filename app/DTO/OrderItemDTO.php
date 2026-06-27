<?php

namespace App\DTO;

class OrderItemDTO
{
    public function __construct(
        public readonly string $productName,
        public readonly int $quantity,
        public readonly float $price
    ) {}

    public function getSubtotal(): float
    {
        return $this->quantity * $this->price;
    }
}
