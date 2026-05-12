<?php

class Cliente {
    private $id;
    private $nome;
    private $email;
    private $telefone;

    public function __construct($id, $nome, $email, $telefone) {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->telefone = $telefone;
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }

    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function getTelefone() { return $this->telefone; }
    public function setTelefone($telefone) { $this->telefone = $telefone; }
}

class Categoria {
    private $id;
    private $nome;
    private $produtos = [];

    public function __construct($id, $nome) {
        $this->id = $id;
        $this->nome = $nome;
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }

    public function adicionarProduto($produto) {
        $this->produtos[] = $produto;
    }

    public function listarProdutos() {
        return $this->produtos;
    }
}

class Produto {
    private $id;
    private $nome;
    private $descricao;
    private $preco;
    private $estoque;
    private $categoria;

    public function __construct($id, $nome, $descricao, $preco, $estoque, $categoria) {
        $this->id = $id;
        $this->nome = $nome;
        $this->descricao = $descricao;
        $this->preco = $preco;
        $this->estoque = $estoque;
        $this->categoria = $categoria;
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }

    public function getDescricao() { return $this->descricao; }
    public function setDescricao($descricao) { $this->descricao = $descricao; }

    public function getPreco() { return $this->preco; }
    public function setPreco($preco) { $this->preco = $preco; }

    public function getEstoque() { return $this->estoque; }
    public function setEstoque($estoque) { $this->estoque = $estoque; }

    public function getCategoria() { return $this->categoria; }
    public function setCategoria($categoria) { $this->categoria = $categoria; }
}

class ItemPedido {
    private $id;
    private $produto;
    private $quantidade;
    private $subtotal;

    public function __construct($id, $produto, $quantidade) {
        $this->id = $id;
        $this->produto = $produto;
        $this->quantidade = $quantidade;
        $this->subtotal = $this->calcularSubtotal();
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getProduto() { return $this->produto; }
    public function setProduto($produto) { $this->produto = $produto; }

    public function getQuantidade() { return $this->quantidade; }
    public function setQuantidade($quantidade) {
        $this->quantidade = $quantidade;
        $this->subtotal = $this->calcularSubtotal();
    }

    public function getSubtotal() { return $this->subtotal; }
    public function setSubtotal($subtotal) { $this->subtotal = $subtotal; }

    public function calcularSubtotal() {
        return $this->produto->getPreco() * $this->quantidade;
    }
}

class Pedido {
    private $id;
    private $data;
    private $status;
    private $total;
    private $cliente;
    private $itens = [];

    public function __construct($id, $data, $status, $cliente) {
        $this->id = $id;
        $this->data = $data;
        $this->status = $status;
        $this->cliente = $cliente;
        $this->total = 0;
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getData() { return $this->data; }
    public function setData($data) { $this->data = $data; }

    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; }

    public function getTotal() { return $this->total; }
    public function setTotal($total) { $this->total = $total; }

    public function getCliente() { return $this->cliente; }
    public function setCliente($cliente) { $this->cliente = $cliente; }

    public function getItens() { return $this->itens; }
    public function setItens($itens) { $this->itens = $itens; }

    public function adicionarItem($item) {
        $this->itens[] = $item;
        $this->total = $this->calcularTotal();
    }

    public function calcularTotal() {
        $total = 0;

        foreach($this->itens as $item) {
            $total += $item->getSubtotal();
        }

        return $total;
    }
}
?>