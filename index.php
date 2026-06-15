<?php

$versao = '0.1.0';

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Jogo da Forca — PHP</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="container">
    <header>
        <h1>Jogo da Forca</h1>

        <p class="abordagem">
            Jogo processado no back-end com PHP
        </p>
    </header>

    <section class="jogo">
        <div class="forca">
            <pre>
 +---+
 |   |
     |
     |
     |
=========
            </pre>
        </div>

        <p class="mensagem">
            O jogo será iniciado nas próximas versões.
        </p>

        <p class="palavra">
            _ _ _ _ _ _ _
        </p>

        <button type="button" disabled>
            Jogar
        </button>
    </section>

    <footer>
        Versão <?= htmlspecialchars($versao) ?>
    </footer>
</main>

</body>
</html>