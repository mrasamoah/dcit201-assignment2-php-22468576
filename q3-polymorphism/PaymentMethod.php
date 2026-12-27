<?php
declare(strict_types=1);
//Asamaoah Kingsley Ofosu 22468576 Question 3
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}