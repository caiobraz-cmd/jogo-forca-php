<?php

declare(strict_types=1);

session_start();

$versao = '1.0.0';
$limiteErros = 6;

$palavras = [
    'COMPUTADOR' => 'Máquina utilizada para processar informações',
    'INTERNET' => 'Rede mundial de computadores',
    'SISTEMA' => 'Conjunto de elementos que trabalham juntos',
    'PROGRAMA' => 'Sequência de instruções executadas pelo computador',
    'TECLADO' => 'Dispositivo utilizado para digitação',
    'SERVIDOR' => 'Computador que fornece recursos para outros computadores'
];

/**
 * Inicia uma nova partida e substitui o estado anterior.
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
 * Monta a representação da palavra com letras e traços.
 */
function montarPalavraOculta(
    string $palavra,
    array $letrasTentadas
): string {
    $resultado = [];

    foreach (str_split($palavra) as $letra) {
        $resultado[] = in_array(
            $letra,
            $letrasTentadas,
            true
        ) ? $letra : '_';
    }

    return implode(' ', $resultado);
}

/**
 * Conta quantas letras incorretas foram escolhidas.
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
 * Verifica se todas as letras foram descobertas.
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

/**
 * Armazena uma mensagem para o próximo carregamento.
 */
function definirMensagem(
    string $texto,
    string $classe = 'mensagem'
): void {
    $_SESSION['mensagem'] = $texto;
    $_SESSION['classe_mensagem'] = $classe;
}

/**
 * Redireciona para a página inicial.
 */
function redirecionar(): void
{
    header('Location: index.php');
    exit;
}

/*
 * Cria uma partida caso ainda não exista uma sessão válida.
 */
if (
    !isset($_SESSION['palavra'])
    || !isset($_SESSION['dica'])
) {
    iniciarJogo($palavras);
}

/*
 * Compatibilidade com sessões de versões anteriores.
 */
if (!isset($_SESSION['letras_tentadas'])) {
    $_SESSION['letras_tentadas'] = [];
}

if (!isset($_SESSION['status'])) {
    $_SESSION['status'] = 'jogando';
}

/*
 * Processamento das ações enviadas pelos formulários.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /*
     * Inicia uma nova partida.
     */
    if (isset($_POST['novo_jogo'])) {
        iniciarJogo($palavras);

        definirMensagem(
            'Uma nova partida foi iniciada.',
            'mensagem sucesso'
        );

        redirecionar();
    }

    /*
     * Processa uma tentativa de letra.
     */
    if (
        isset($_POST['letra'])
        && $_SESSION['status'] === 'jogando'
    ) {
        $letra = strtoupper(trim($_POST['letra']));

        if (preg_match('/^[A-Z]$/', $letra) !== 1) {
            definirMensagem(
                'A tentativa enviada não é válida.',
                'mensagem erro'
            );

            redirecionar();
        }

        if (
            in_array(
                $letra,
                $_SESSION['letras_tentadas'],
                true
            )
        ) {
            definirMensagem(
                "A letra {$letra} já foi escolhida.",
                'mensagem aviso'
            );

            redirecionar();
        }

        $_SESSION['letras_tentadas'][] = $letra;

        $palavraAtual = $_SESSION['palavra'];
        $tentativasAtuais = $_SESSION['letras_tentadas'];

        $errosAtuais = contarErros(
            $palavraAtual,
            $tentativasAtuais
        );

        $venceu = verificarVitoria(
            $palavraAtual,
            $tentativasAtuais
        );

        if ($venceu) {
            $_SESSION['status'] = 'venceu';

            definirMensagem(
                'Parabéns! Você descobriu a palavra.',
                'mensagem sucesso mensagem-final'
            );
        } elseif ($errosAtuais >= $limiteErros) {
            $_SESSION['status'] = 'perdeu';

            definirMensagem(
                "Você perdeu! A palavra era {$palavraAtual}.",
                'mensagem erro mensagem-final'
            );
        } elseif (strpos($palavraAtual, $letra) !== false) {
            definirMensagem(
                "Boa! A letra {$letra} está na palavra.",
                'mensagem sucesso'
            );
        } else {
            definirMensagem(
                "A letra {$letra} não está na palavra.",
                'mensagem erro'
            );
        }

        redirecionar();
    }

    /*
     * Redireciona qualquer POST não reconhecido.
     */
    redirecionar();
}

$palavra = $_SESSION['palavra'];
$dica = $_SESSION['dica'];
$letrasTentadas = $_SESSION['letras_tentadas'];
$status = $_SESSION['status'];

$erros = contarErros(
    $palavra,
    $letrasTentadas
);

$tentativasRestantes = max(
    0,
    $limiteErros - $erros
);

$palavraOculta = montarPalavraOculta(
    $palavra,
    $letrasTentadas
);

$quantidadeLetras = strlen($palavra);
$alfabeto = range('A', 'Z');

$mensagem = $_SESSION['mensagem']
    ?? 'Escolha uma letra para realizar uma tentativa.';

$classeMensagem = $_SESSION['classe_mensagem']
    ?? 'mensagem';

unset(
    $_SESSION['mensagem'],
    $_SESSION['classe_mensagem']
);

if ($status === 'venceu') {
    $textoStatus = 'Vitória';
} elseif ($status === 'perdeu') {
    $textoStatus = 'Derrota';
} else {
    $textoStatus = 'Em andamento';
}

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

$indiceForca = min(
    $erros,
    $limiteErros
);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="Jogo da forca processado no back-end com PHP."
    >

    <title>Jogo da Forca — PHP</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="container">
    <header>
        <h1>Jogo da Forca</h1>

        <p class="abordagem">
            Processamento realizado no back-end com PHP
        </p>
    </header>

    <section
        class="jogo <?= htmlspecialchars($status) ?>"
        aria-label="Área principal do jogo"
    >
        <div class="forca">
            <pre
                aria-label="Desenho da forca com <?= $erros ?> erros"
            ><?= htmlspecialchars($estagiosForca[$indiceForca]) ?></pre>
        </div>

        <p class="dica">
            <strong>Dica:</strong>
            <?= htmlspecialchars($dica) ?>
        </p>

        <p
            class="<?= htmlspecialchars($classeMensagem) ?>"
            role="status"
            aria-live="polite"
        >
            <?= htmlspecialchars($mensagem) ?>
        </p>

        <p
            class="palavra"
            aria-label="Palavra do jogo"
        >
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
                Status:
                <strong><?= htmlspecialchars($textoStatus) ?></strong>
            </p>

            <p>
                Letras:
                <strong><?= $quantidadeLetras ?></strong>
            </p>

            <p>
                Erros:
                <strong>
                    <?= $erros ?> de <?= $limiteErros ?>
                </strong>
            </p>

            <p>
                Restantes:
                <strong><?= $tentativasRestantes ?></strong>
            </p>
        </div>

        <form
            method="POST"
            action="index.php"
            class="teclado"
            aria-label="Teclado de letras"
        >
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
                    aria-label="Escolher letra <?= htmlspecialchars($letra) ?>"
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

            <?= count($letrasTentadas) > 0
                ? htmlspecialchars(implode(', ', $letrasTentadas))
                : 'nenhuma'
            ?>
        </p>

        <form
            method="POST"
            action="index.php"
            class="form-novo-jogo"
        >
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