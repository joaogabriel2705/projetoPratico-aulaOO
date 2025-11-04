<?php

namespace Src;

use DateTime;

class Client
{
    public static int $autoIncrement = 1;

    public function __construct(
        private string $name,
        private string $email,
        private string $address,
        private string $register,
        private DateTime $createAt = new DateTime(),
        private int $id = 0,
    ) {
        if ($this->id === 0)
            $this->id = self::$autoIncrement++;
    }

    public function getID(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRegister(): string
    {
        return $this->register;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getCreateAt(): string
    {
        return $this->createAt->format('d/m/Y H:i:s');
    }
}