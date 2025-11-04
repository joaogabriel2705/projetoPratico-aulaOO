<?php

require_once('src/ProdutoController.php');
require_once('src/ClientController.php');
require_once('src/StockController.php');

use Src\ClientController;
use Src\ProdutoController;
use Src\StockController;

$produtoCtrl = new ProdutoController();
$clientCtrl = new ClientController();
$stockCtrl = new StockController($produtoCtrl);

/**
 * ======================================================
 * ESTOQUE
 * ======================================================
 */

/**
 * Função para adicionar itens ao estoque.
 * @param StockController $stockCtrl Instância do controlador de estoque.
 */
function addItemsToStock(StockController $stockCtrl)
{
    echo "\n--- ADICIONAR PRODUTO AO ESTOQUE ---\n";
    echo "Digite o código (ID) do produto: ";
    $id = (int) trim(fgets(STDIN));
    echo "Digite a quantidade para adicionar: ";
    $qtd = (int) trim(fgets(STDIN));

    echo $stockCtrl->addItems($id, $qtd);
}

/**
 * Função para buscar um produto no estoque.
 * @param StockController $stockCtrl Instância do controlador de estoque.
 */
function findProductInStock(StockController $stockCtrl)
{
    echo "\n--- BUSCAR PRODUTO NO ESTOQUE ---\n";
    echo "Digite o código (ID) do produto: ";
    $id = (int) trim(fgets(STDIN));

    echo $stockCtrl->getStockQuantity($id);
}

/**
 * Função para atualizar a quantidade de um produto no estoque.
 * @param StockController $stockCtrl Instância do controlador de estoque.
 */
function updateStockQuantity(StockController $stockCtrl)
{
    echo "\n--- ATUALIZAR ESTOQUE ---\n";
    echo "Digite o código (ID) do produto: ";
    $id = (int) trim(fgets(STDIN));
    echo "Digite a NOVA quantidade total em estoque: ";
    $qtd = (int) trim(fgets(STDIN));

    echo $stockCtrl->updateStock($id, $qtd);
}

/**
 * ======================================================
 * PRODUTO
 * ======================================================
 */

/**
 * Função para criar um novo produto.
 * @param ProdutoController $produtoCtrl Instância do controlador de produto.
 */
function createProduct(ProdutoController $produtoCtrl)
{
    echo "\n--- CADASTRAR PRODUTO ---\n";
    echo "Nome: ";
    $nome = trim(fgets(STDIN));
    echo "Preço: ";
    $preco = (float) trim(fgets(STDIN));
    echo "Quantidade: ";
    $qtd = (int) trim(fgets(STDIN));

    // Chama o método do controlador e exibe a mensagem de retorno
    echo $produtoCtrl->create($nome, $preco, $qtd) . "\n";
}

/**
 * Função para buscar um produto por ID ou nome.
 * @param ProdutoController $produtoCtrl Instância do controlador de produto.
 */
function findProduct(ProdutoController $produtoCtrl)
{
    echo "\n--- BUSCAR PRODUTO ---\n";
    echo "Buscar por (1) ID ou (2) Nome? ";
    $tipo = trim(fgets(STDIN));

    if ($tipo == "1") {
        echo "Digite o ID: ";
        $id = (int) trim(fgets(STDIN));
        echo $produtoCtrl->searchById($id) . "\n";
    } else if ($tipo == "2") {
        echo "Digite o Nome: ";
        $nome = trim(fgets(STDIN));
        echo $produtoCtrl->searchByName($nome) . "\n";
    } else {
        echo "Opção inválida.\n";
    }
}

/**
 * Função para remover um produto pelo ID.
 * @param ProdutoController $produtoCtrl Instância do controlador de produto.
 */
function removeProduct(ProdutoController $produtoCtrl)
{
    echo "\n--- REMOVER PRODUTO ---\n";
    echo "Digite o ID para remover: ";
    $id = (int) trim(fgets(STDIN));
    echo $produtoCtrl->remove($id) . "\n";
}

/**
 * Função para criar um novo cliente.
 * @param ClientController $clienteCtrl Instância do controlador de cliente.
 */
function createClient(ClientController $clientCtrl)
{
    echo "\n--- CADASTRAR PRODUTO ---\n";
    echo "Nome: ";
    $name = trim(fgets(STDIN));
    echo "Email: ";
    $email = (string) trim(fgets(STDIN));
    echo "RG: ";
    $rg = (string) trim(fgets(STDIN));
    echo "Endereço: ";
    $address = (string) trim(fgets(STDIN));

    // Chama o método do controlador e exibe a mensagem de retorno
    echo $clientCtrl->create($name, $email, $rg, $address) . "\n";
}

while (true) {
    echo "\n==== MENU PRINCIPAL ====\n",
        "1. Módulo Produto (Catálogo)\n",
        "2. Módulo Cliente\n",
        "3. Módulo Estoque\n",
        "5. Sair\n",
        "Escolha: ";

    $op = trim(fgets(STDIN));

    if ($op == "1") {
        $continue = true;

        while ($continue) {
            echo "\n--- MÓDULO PRODUTO ---\n",
                "1. Cadastrar Produto\n",
                "2. Listar Produtos\n",
                "3. Buscar Produto\n",
                "4. Remover Produto\n",
                "9. Voltar ao menu principal\n",
                "Escolha: ";

            $op2 = trim(fgets(STDIN));

            match ($op2) {
                "1" => createProduct($produtoCtrl),
                "2" => print ($produtoCtrl->list()),
                "3" => findProduct($produtoCtrl),
                "4" => removeProduct($produtoCtrl),
                "9" => $continue = false,
                default => print ("Opção inválida!\n"),
            };
        }
    } elseif ($op == "2") {
        $continue = true;

        while ($continue) {
            echo "\n--- MÓDULO CLIENTE ---\n",
                "1. Cadastrar Cliente\n",
                "2. Listar Clientes\n",
                "9. Voltar ao menu principal\n",
                "Escolha: ";

            $op2 = trim(fgets(STDIN));

            match ($op2) {
                "1" => createClient($clientCtrl),
                "2" => print ($clientCtrl->list()),
                "9" => $continue = false,
                default => print ("Opção inválida!\n"),
            };
        }
    } elseif ($op == "3") {
        $continue = true;

        while ($continue) {
            echo "\n--- MÓDULO ESTOQUE ---\n",
                "1. Adicionar itens ao Estoque\n",
                "2. Relatório de Estoque\n",
                "3. Buscar Produto no Estoque\n",
                "4. Atualizar Estoque\n",
                "9. Voltar ao menu principal\n",
                "Escolha: ";

            $op2 = trim(fgets(STDIN));

            match ($op2) {
                "1" => addItemsToStock($stockCtrl),
                "2" => print ($stockCtrl->generateReport()),
                "3" => findProductInStock($stockCtrl),
                "4" => updateStockQuantity($stockCtrl),
                "9" => $continue = false,
                default => print ("Opção inválida!\n"),
            };
        }
    } elseif ($op == "5") {
        echo "Saindo... \n";
        exit;
    } else {
        echo "Opção inválida no menu principal!\n";
    }
}
