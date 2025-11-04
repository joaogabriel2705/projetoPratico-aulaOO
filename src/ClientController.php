<?php

namespace Src;

require_once('Client.php');
require_once('Validation.php');

class ClientController
{
    private array $clientList = [];

    public function create(string $name, string $email, string $rg, string $address)
    {
        if (!Validation::isValidName($name))
            return "Nome inválido deve ter no mínimo 3 caracteres e no máximo 30";

        if (!Validation::isValidEmail($email))
            return "Email inválido";

        if (!Validation::isValidRegister($rg))
            return "Documento Inválido";

        if (!Validation::isValidAddress($address))
            return "Endereço inválido deve ter no máximo 30 caracteres";

        $client = new Client($name, $email, $address, $rg);

        $this->clientList[$client->getID()] = $client;

        return "Cliente {$name} cadastrado com sucesso";
    }

    public function list(): string
    {
        if (empty($this->clientList))
            return "Nenhum cliente cadastrado.";

        $output = "Lista de clientes:\n";

        foreach ($this->clientList as $client) {
            $output .= "ID: {$client->getID()} | Nome: {$client->getName()} | ";
            $output .= "Email: {$client->getEmail()} | Endereço: {$client->getAddress()} | ";
            $output .= "RG: {$client->getRegister()} | Data: {$client->getCreateAt()}\n";
        }

        return $output;
    }

    public function searchById(string|int $parameter): string
    {
        return isset($this->clientList[$parameter])
            ? "Encontrado: {$this->clientList[$parameter]->getName()} - RG {$this->clientList[$parameter]->getRegister()}"
            : "Cliente não encontrado.";
    }

    public function remove(string $rg): string
    {
        if (isset($this->clientList[$rg])) {
            unset($this->clientList[$rg]);
            return "Cliente removido com sucesso";
        }

        return "O rg não foi encontrado";
    }
}