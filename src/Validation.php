<?php

namespace Src;

class Validation
{
    public static function isValidName(string $name): bool
    {
        return preg_match('/^[A-Za-zÀ-ÖØ-öø-ÿ\s]{3,30}$/u', $name);
    }

    public static function isValidPrice(float $price): bool
    {
        return $price >= 1 && $price <= 10000;
    }

    public static function isValidQuantity(int $qtd): bool
    {
        return $qtd >= 0;
    }

    public static function isValidEmail(string $email): string|bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function isValidRegister(string $rg): bool|int
    {
        return preg_match('/(^\d{3}\.\d{3}\.\d{3}\-\d{2}$)|(^\d{2}\.\d{3}\.\d{3}\/\d{4}\-\d{2}$)/', $rg);
    }

    public static function isValidAddress(string $address): bool
    {
        return strlen($address) < 30;
    }
}
