<?php
declare(strict_types=1);

/*
Name: Basky Somaila
Student ID: 22484674
Question 4: Abstraction
*/

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}