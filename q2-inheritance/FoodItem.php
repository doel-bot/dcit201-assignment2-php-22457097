<?php
/**
 * Name: Elizabeth Dogbey
 * Student ID: 22457097
 * Question 2
 */
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
        $this->checkDate($expiryDate);
    }

    public function isExpired(string $today): bool
    {
        $this->checkDate($today);
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", Expires: {$this->expiryDate}";
    }

    private function checkDate(string $date): void
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("Invalid date: $date (use Y-m-d).");
        }
    }
}

