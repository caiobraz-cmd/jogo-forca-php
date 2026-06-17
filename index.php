<?php

session_start();

$versao = '0.4.0';

$palavras = [
    'COMPUTADOR' => 'Máquina utilizada para processar informações',
    'INTERNET' => 'Rede mundial de computadores',
    'SISTEMA' => 'Conjunto de elementos que trabalham juntos',
    'PROGRAMA' => 'Sequência de instruções executadas pelo computador',
    'TECLADO' => 'Dispositivo utilizado para digitação',
    'SERVIDOR' => 'Computador que fornece recursos para outros computadores'
];

/**
 * Inicia uma nova partida.
 */
function iniciarJogo(array $palavras): void
{
    $palavraSorteada = array_rand($palavras);

    $_SESSION['palavra'] = $palavraSorteada;
    $_SESSION['dica'] = $palavras[$palavraSorteada];
    $_SESSION['letras_tentadas'] = [];
    $_SESSION['status'] = 'jogando';
}

/**
 * Monta a palavra mostrando apenas as letras acertadas.
 */
function montarPalavraOculta(
    string $palavra,
    array $letrasTentadas
): string {
    $resultado = [];

    foreach (str_split($palavra) as $letra) {
        if (in_array($letra, $letrasTentadas, true)) {
            $resultado[] = $letra;
        } else {
            $resultado[] = '_';
        }
    }

    return implode(' ', $resultado);
}

/**
 * Conta as letras incorretas escolhidas pelo jogador.
 */
function contarErros(
    string $palavra,
    array $letrasTentadas
): int {
    $erros = 0;

    foreach ($letrasTentadas as $letra) {
        if (strpos($palavra, $letra) === false) {
            $erros++;
        }
    }

    return $erros;
}

/**
 * Verifica se todas as letras da palavra foram reveladas.
 */
function verificarVitoria(
    string $palavra,
    array $letrasTentadas
): bool {
    foreach (str_split($palavra) as $letra) {
        if (!in_array($letra, $letrasTentadas, true)) {
            return false;
        }
    }

    return true;
}

if (!isset($_SESSION['palavra'])) {
    iniciarJogo($palavras);
}

/*
 * Compatibilidade com sessões criadas nas versões anteriores.
 */
if (!isset($_SESSION['letras_tentadas'])) {
    $_SESSION['letras_tentadas'] = [];
}

if (!isset($_SESSION['status'])) {
    $_SESSION['status'] = 'jogando';
}

/*
 * Reinicia a partida quando o botão Nova partida é enviado.
 */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['novo_jogo'])
) {
    iniciarJogo($palavras);

    header('Location: index.php');
    exit;
}

$mensagem = 'Escolha uma letra para realizar uma tentativa.';
$classeMensagem = 'mensagem';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['letra'])
    && $_SESSION['status'] === 'jogando'
) {
    $letra = strtoupper(trim($_POST['letra']));

    $letraValida = preg_match('/^[A-Z]$/', $letra);

    if (!$letraValida) {
        $mensagem = 'A tentativa enviada não é válida.';
        $classeMensagem = 'mensagem erro';
    } elseif (
        in_array(
            $letra,
            $_SESSION['letras_tentadas'],
            true
        )
    ) {
        $mensagem = "A letra {$letra} já foi escolhida.";
        $classeMensagem = 'mensagem aviso';
    } else {
        $_SESSION['letras_tentadas'][] = $letra;

        if (strpos($_SESSION['palavra'], $letra) !== false) {
            $mensagem = "Boa! A letra {$letra} está na palavra.";
            $classeMensagem = 'mensagem sucesso';
        } else {
            $mensagem = "A letra {$letra} não está na palavra.";
            $classeMensagem = 'mensagem erro';
        }
    }
}

$palavra = $_SESSION['palavra'];
$dica = $_SESSION['dica'];
$letrasTentadas = $_SESSION['letras_tentadas'];

$erros = contarErros(
    $palavra,
    $letrasTentadas
);

$venceu = verificarVitoria(
    $palavra,
    $letrasTentadas
);

if ($venceu) {
    $_SESSION['status'] = 'venceu';

    $mensagem = 'Parabéns! Você descobriu a palavra.';
    $classeMensagem = 'mensagem sucesso mensagem-final';
} elseif ($erros >= 6) {
    $_SESSION['status'] = 'perdeu';

    $mensagem = "Você perdeu! A palavra era {$palavra}.";
    $classeMensagem = 'mensagem erro mensagem-final';
}

$status = $_SESSION['status'];

$palavraOculta = montarPalavraOculta(
    $palavra,
    $letrasTentadas
);

$quantidadeLetras = strlen($palavra);

$alfabeto = range('A', 'Z');

$estagiosForca = [
    0 => <<<'FORCA'
 +---+
 |   |
     |
     |
     |
=========
FORCA,

    1 => <<<'FORCA'
 +---+
 |   |
 O   |
     |
     |
=========
FORCA,

    2 => <<<'FORCA'
 +---+
 |   |
 O   |
 |   |
     |
=========
FORCA,

    3 => <<<'FORCA'
 +---+
 |   |
 O   |
/|   |
     |
=========
FORCA,

    4 => <<<'FORCA'
 +---+
 |   |
 O   |
/|\  |
     |
=========
FORCA,

    5 => <<<'FORCA'
 +---+
 |   |
 O   |
/|\  |
/    |
=========
FORCA,

    6 => <<<'FORCA'
 +---+
 |   |
 O   |
/|\  |
/ \  |
=========
FORCA
];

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

    <section class="jogo <?= htmlspecialchars($status) ?>">
        <div class="forca">
            <pre><?= htmlspecialchars($estagiosForca[$erros]) ?></pre>
        </div>

        <p class="dica">
            <strong>Dica:</strong>
            <?= htmlspecialchars($dica) ?>
        </p>

        <p class="<?= htmlspecialchars($classeMensagem) ?>">
            <?= htmlspecialchars($mensagem) ?>
        </p>

        <p class="palavra">
            <?php if ($status === 'perdeu'): ?>
                <?= htmlspecialchars(
                    implode(' ', str_split($palavra))
                ) ?>
            <?php else: ?>
                <?= htmlspecialchars($palavraOculta) ?>
            <?php endif; ?>
        </p>

        <div class="informacoes">
            <p>
                Letras:
                <strong><?= $quantidadeLetras ?></strong>
            </p>

            <p>
                Erros:
                <strong><?= $erros ?> de 6</strong>
            </p>
        </div>

        <form method="POST" class="teclado">
            <?php foreach ($alfabeto as $letra): ?>
                <?php
                $letraJaTentada = in_array(
                    $letra,
                    $letrasTentadas,
                    true
                );

                $partidaEncerrada = $status !== 'jogando';

                $classeLetra = '';

                if ($letraJaTentada) {
                    if (strpos($palavra, $letra) !== false) {
                        $classeLetra = 'letra-correta';
                    } else {
                        $classeLetra = 'letra-incorreta';
                    }
                }
                ?>

                <button
                    type="submit"
                    name="letra"
                    value="<?= htmlspecialchars($letra) ?>"
                    class="<?= htmlspecialchars($classeLetra) ?>"
                    <?= (
                        $letraJaTentada || $partidaEncerrada
                    ) ? 'disabled' : '' ?>
                >
                    <?= htmlspecialchars($letra) ?>
                </button>
            <?php endforeach; ?>
        </form>

        <p class="tentadas">
            <strong>Letras tentadas:</strong>

            <?php if (count($letrasTentadas) > 0): ?>
                <?= htmlspecialchars(
                    implode(', ', $letrasTentadas)
                ) ?>
            <?php else: ?>
                nenhuma
            <?php endif; ?>
        </p>

<form method="POST" class="form-novo-jogo">
    <button
        type="submit"
        name="novo_jogo"
        value="1"
        class="botao-novo-jogo"
    >
        <?= $status === 'jogando'
            ? 'Trocar palavra'
            : 'Jogar novamente'
        ?>
    </button>
</form>
    </section>

    <footer>
        Versão <?= htmlspecialchars($versao) ?>
    </footer>
</main>

</body>
</html>