<?php

namespace App\DTO;

class OrderDTO
{
    /**
     * @param int $userId
     * @param array<OrderItemDTO> $items
     */
    public function __construct(
        public readonly int $userId,
        public readonly array $items
    ) {}
}
