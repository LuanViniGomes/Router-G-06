<?php

$id = $_GET['id'] ?? null;
$categoria = $_GET['cat'] ?? null;

?>

<h1>Produtos</h1>

<h2>Escolha um produto:</h2>

<ul>
    <li>
        <a href="/Router/product?id=1&cat=notebook">
            Notebook
        </a>
    </li>

    <li>
        <a href="/Router/product?id=2&cat=mouse">
            Mouse
        </a>
    </li>

    <li>
        <a href="/Router/product?id=3&cat=teclado">
            Teclado
        </a>
    </li>
</ul>

<hr>

<h2>Produto selecionado</h2>

<p>
    ID:
    <?= $id !== null ? htmlspecialchars($id) : 'Nenhum' ?>
</p>

<p>
    Categoria:
    <?= $categoria !== null ? htmlspecialchars($categoria) : 'Nenhuma' ?>
</p>