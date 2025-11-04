<?php

namespace Src;

require_once('ProdutoController.php');

class StockController
{
    public array $product_list = [];

    public function __construct(
        public ProdutoController $produtoController
    ) {
    }

    public function addItems(int $productId, int $quantityToAdd): string
    {
        $product = $this->produtoController->getById($productId);

        if ($product === null)
            return ">> Erro: Produto com código {$productId} não existe. Cadastro no estoque não realizado.\n";

        if ($quantityToAdd <= 0)
            return ">> Erro: A quantidade deve ser maior que zero.\n";

        $productName = $product->getName();
        echo ">> Produto encontrado: {$productName}\n";

        // Se o item já existe no estoque, soma a quantidade. Senão, cria a entrada.
        if (isset($this->product_list[$productId])) {
            $this->product_list[$productId] += $quantityToAdd;
        } else {
            $this->product_list[$productId] = $quantityToAdd;
        }

        return ">> Sucesso: {$quantityToAdd} unidade(s) de '{$productName}' armazenada(s). Estoque atual: {$this->product_list[$productId]}.\n";
    }


    public function generateReport(): string
    {
        if (empty($this->product_list)) {
            return "--- O estoque está vazio ---\n";
        }

        $report = "--- RELATÓRIO DE ESTOQUE ---\n";
        foreach ($this->product_list as $productId => $quantity) {
            $product = $this->produtoController->getById($productId);
            $productName = $product ? $product->getName() : "Produto Desconhecido (ID:{$productId})";
            $report .= "- Nome: {$productName} | Quantidade: {$quantity}\n";
        }
        return $report;
    }

    public function getStockQuantity(int $productId): string
    {
        $product = $this->produtoController->getById($productId);
        if ($product === null) {
            return ">> Produto com código {$productId} não existe no catálogo.\n";
        }

        $quantity = $this->product_list[$productId] ?? 0; // Se não estiver no array de estoque, a quantidade é 0

        return ">> O produto '{$product->getName()}' possui {$quantity} unidade(s) em estoque.\n";
    }

    public function updateStock(int $productId, int $newQuantity): string
    {
        $product = $this->produtoController->getById($productId);

        if ($product === null)
            return ">> Erro: Produto com código {$productId} não existe no catálogo.\n";

        if ($newQuantity < 0)
            return ">> Erro: A quantidade não pode ser negativa.\n";

        if (!isset($this->product_list[$productId]))
            return ">> Aviso: O produto '{$product->getName()}' não estava no estoque. Adicionando com a nova quantidade.\n";

        $this->product_list[$productId] = $newQuantity;

        return ">> Sucesso: Estoque de '{$product->getName()}' atualizado para {$newQuantity} unidade(s).\n";
    }

}