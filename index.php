<?php
$nomeLanchonete = "Chef Snoopy's";
$logoSnoop = "img/logo.jpg";

$cardapio = [
    "Lanches" => [
        ["nome" => "Bacon do Baron Vermelho", "foto" => "img/bacon.jpg", "preco" => "R$ 38,00"],
        ["nome" => "Charlie Brown Classic", "foto" => "img/salada.jpg", "preco" => "R$ 32,00"],
        ["nome" => "Crispy do Joe Cool", "foto" => "img/frango.jpg", "preco" => "R$ 35,00"],
    ],
    "Acompanhamentos" => [
        ["nome" => "Batatas do Woodstock", "foto" => "img/batata.jpg", "preco" => "R$ 18,00"],
        ["nome" => "Anéis de Coleira", "foto" => "img/cebola.jpg", "preco" => "R$ 22,00"],
        ["nome" => "Snack da Casinha", "foto" => "img/queijo.jpg", "preco" => "R$ 24,00"],
    ],
    "Bebidas" => [
        ["nome" => "Tinta do Cartunista", "foto" => "img/coca.jpg", "preco" => "R$ 10,00"],
        ["nome" => "Sinfonia Vermelha", "foto" => "img/soda.jpg", "preco" => "R$ 16,00"],
        ["nome" => "Banca da Lucy", "foto" => "img/limonada.jpg", "preco" => "R$ 14,00"],
    ]
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?php echo $nomeLanchonete; ?> - Cardápio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="header-content">
        <img src="<?php echo $logoSnoop; ?>" alt="Logo Snoop" class="logo">
        <h1><?php echo $nomeLanchonete; ?></h1>
    </div>
</header>

<main class="container">
    <?php foreach ($cardapio as $categoria => $produtos): ?>
        <section class="secao">
            <h2 class="titulo-categoria"><?php echo $categoria; ?></h2>
            <div class="grid-produtos">
                <?php foreach ($produtos as $produto): ?>
                    <div class="card-produto">
                        <img src="<?php echo $produto['foto']; ?>" alt="<?php echo $produto['nome']; ?>">
                        <h3><?php echo $produto['nome']; ?></h3>
                        <p class="preco"><?php echo $produto['preco']; ?></p>
                        <button class="btn-comprar">Comprar</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</main>

</body>
</html>