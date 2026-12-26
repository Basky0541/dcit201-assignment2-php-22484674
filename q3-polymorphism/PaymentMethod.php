<?php
declare(strict_types=1);

/*
Name: Basky Somaila
Student ID: 22484674
Question 3: Polymorphism
*/

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}