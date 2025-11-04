<?php

namespace Src;

/** 
 * IMPORTS
 * */
require_once('Validation.php');
require_once('Product.php');

use DateTime;

class ProdutoController
{
    private array $product_list = [];

    public function create(string $name, float $price, int $quantity): string
    {
        if (!Validation::isValidName($name))
            return "Nome inválido! Deve ter entre 3 e 30 caracteres.";

        if (!Validation::isValidPrice($price))
            return "Preço inválido! Deve estar entre 1 e 10000.";

        if (!Validation::isValidQuantity($quantity))
            return "Quantidade inválida!";

        $product = new Product($name, $price, $quantity, new DateTime());
        $this->product_list[$product->getIdProduct()] = $product;

        return "Produto '{$name}' cadastrado com sucesso!";
    }

    public function list(): string
    {
        if (empty($this->product_list))
            return "Nenhum produto cadastrado.";

        $output = "Lista de Produtos:\n";

        foreach ($this->product_list as $product) {
            $output .= "ID: {$product->getIdProduct()} | Nome: {$product->getName()} | ";
            $output .= "Preço: R$ {$product->getPrice()} | Quantidade: {$product->getQuantity()} | ";
            $output .= "Data: {$product->getCreatedAt()}\n";
        }

        return $output;
    }

    public function searchById(int $id): string
    {
        return isset($this->product_list[$id])
            ? "Encontrado: {$this->product_list[$id]->getName()} - R$ {$this->product_list[$id]->getPrice()}"
            : "Produto não encontrado.";
    }

    public function getById(int $id): ?Product
    {
        return $this->product_list[$id] ?? null;
    }

    public function searchByName(string $name): string
    {
        foreach ($this->product_list as $product) {
            if (strcasecmp($product->getName(), $name) === 0)
                return "Encontrado: {$product->getName()} - R$ {$product->getPrice()}";
        }

        return "Produto não encontrado.";
    }

    public function remove(int $id): string
    {
        if (isset($this->product_list[$id])) {
            unset($this->product_list[$id]);
            return "Produto removido com sucesso!";
        }

        return "Produto não encontrado.";
    }
}
