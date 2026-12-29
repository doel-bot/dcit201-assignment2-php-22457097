<?php
/**
 * Name: Elizabeth Dogbey
 * Student ID: 22457097
 * Question 3
 */
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}