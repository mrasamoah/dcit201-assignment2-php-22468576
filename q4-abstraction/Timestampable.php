<?php
declare(strict_types=1);
//Asamoah Kingsley Ofosu 22468576 Question 4
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}