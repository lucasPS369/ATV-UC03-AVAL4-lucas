<?php
if (isset($_GET['pais'])) {
    $pais = str_replace(" ", "%20", $_GET['pais']); 

    $url = "https://restcountries.com/v3.1/name/$pais?fullText=true";
    $response = file_get_contents($url);

    if ($response !== false) {
        $data = json_decode($response, true);

        if (isset($data[0])) {
            $paisInfo = $data[0];
        } else {
            $erro = "País não encontrado.";
        }
    } else {
        $erro = "Erro ao conectar com a API.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Buscar País</title>
</head>
<body>
    <form method="get">
        <label>Digite o nome do país:</label>
        <input type="text" name="pais" required>
        <button type="submit">Buscar</button>
    </form>

    <?php if (isset($paisInfo)): ?>
        <h2>Informações do País:</h2>
        Nome Oficial: <?= $paisInfo['name']['official'] ?? 'Não informado' ?><br>
        Capital: <?= $paisInfo['capital'][0] ?? 'Não informado' ?><br>
        População: <?= $paisInfo['population'] ?? 'Não informado' ?><br>
        Continente: <?= $paisInfo['continents'][0] ?? 'Não informado' ?><br>
        Sub-região: <?= $paisInfo['subregion'] ?? 'Não informado' ?><br>
    <?php elseif (isset($erro)): ?>
        <p><?= $erro ?></p>
    <?php endif; ?>
</body>
</html>