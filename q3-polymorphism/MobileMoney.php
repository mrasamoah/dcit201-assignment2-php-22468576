<?php
declare(strict_types=1);
//Asamaoah Kingsley Ofosu 22468576 Question 3
class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Invalid mobile money phone number."
            );
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}