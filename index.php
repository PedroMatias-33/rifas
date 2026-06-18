<?php
$campanha = $premio = $valor = $data = $quantidade = "";
$erros = [];
$imagemCaminho = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $campanha = trim($_POST["campanha"] ?? "");
    $premio = trim($_POST["premio"] ?? "");
    $valor = trim($_POST["valor"] ?? "");
    $data = trim($_POST["data"] ?? "");
    $quantidade = trim($_POST["quantidade"] ?? "");

    if ($campanha == "") {
        $erros[] = "Informe o nome da campanha.";
    }

    if ($premio == "") {
        $erros[] = "Informe o prêmio da rifa.";
    }

    if ($valor == "") {
        $erros[] = "Informe o valor do bilhete.";
    }

    if ($data == "") {
        $erros[] = "Informe a data do sorteio.";
    }

    if ($quantidade == "") {
        $erros[] = "Informe a quantidade de bilhetes.";
    } else {
        $quantidadeValidada = filter_var($quantidade, FILTER_VALIDATE_INT);

        if ($quantidadeValidada === false || $quantidadeValidada < 50 || $quantidadeValidada > 500) {
            $erros[] = "A quantidade deve ser entre 50 e 500 bilhetes.";
        } else {
            $quantidade = $quantidadeValidada;
        }
    }

    if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] == 0) {
        $nomeArquivo = basename($_FILES["imagem"]["name"]);
        $extensao = strtolower(pathinfo($nomeArquivo, PATHINFO_EXTENSION));
        $permitidas = ["jpg", "jpeg", "png", "gif", "webp"];

        if (in_array($extensao, $permitidas)) {
            $novoNome = "premio_" . time() . "." . $extensao;
            $destino = "uploads/" . $novoNome;

            if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $destino)) {
                $imagemCaminho = $destino;
            }
        } else {
            $erros[] = "A imagem deve ser JPG, PNG, GIF ou WEBP.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerador de Rifas em PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Gerador de Rifas em PHP</h1>

    <section class="area-formulario">
        <?php
        if (count($erros) > 0) {
            echo "<div class='erro'><ul>";
            foreach ($erros as $erro) {
                echo "<li>$erro</li>";
            }
            echo "</ul></div>";
        }
        ?>

        <form method="post" enctype="multipart/form-data">
            <label for="campanha">Nome da campanha</label>
            <input type="text" id="campanha" name="campanha" value="<?= htmlspecialchars($campanha) ?>" placeholder="Ex: Ação entre amigos">

            <label for="premio">Prêmio(s)</label>
            <input type="text" id="premio" name="premio" value="<?= htmlspecialchars($premio) ?>" placeholder="Ex: Cesta premium + voucher">

            <label for="valor">Valor do bilhete</label>
            <input type="text" id="valor" name="valor" value="<?= htmlspecialchars($valor) ?>" placeholder="Ex: R$ 10,00">

            <label for="data">Data do sorteio</label>
            <input type="date" id="data" name="data" value="<?= htmlspecialchars($data) ?>">

            <label for="quantidade">Quantidade de bilhetes (50 até 500)</label>
            <input type="number" id="quantidade" name="quantidade" min="50" max="500" value="<?= htmlspecialchars($quantidade) ?>">

            <label for="imagem">Imagem do prêmio (opcional)</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">

            <button type="submit">Gerar Rifas</button>
        </form>
    </section>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && count($erros) == 0): ?>
        <button class="botao-imprimir" onclick="window.print()">Imprimir Bilhetes</button>

        <div class="info">
            Foram gerados <strong><?= $quantidade ?></strong> bilhetes para a campanha <strong><?= htmlspecialchars($campanha) ?></strong>.
        </div>

        <section class="area-bilhetes">
            <?php for ($i = 1; $i <= $quantidade; $i++): ?>
                <?php $numero = str_pad($i, 3, "0", STR_PAD_LEFT); ?>
                <article class="bilhete">
                    <div class="lateral">RIFA Nº <?= $numero ?></div>

                    <div class="conteudo">
                        <h2><?= htmlspecialchars($campanha) ?></h2>
                        <p><strong>Prêmio:</strong> <?= htmlspecialchars($premio) ?></p>
                        <p><strong>Valor:</strong> <?= htmlspecialchars($valor) ?></p>
                        <p><strong>Sorteio:</strong> <?= date("d/m/Y", strtotime($data)) ?></p>
                        <p><strong>Nome:</strong> __________________________</p>
                        <p><strong>Telefone:</strong> _______________________</p>

                        <?php if ($imagemCaminho != ""): ?>
                            <img class="imagem-premio" src="<?= $imagemCaminho ?>" alt="Imagem do prêmio">
                        <?php endif; ?>
                    </div>

                    <div class="numero"><?= $numero ?></div>
                </article>
            <?php endfor; ?>
        </section>
    <?php endif; ?>
</div>
</body>
</html>
