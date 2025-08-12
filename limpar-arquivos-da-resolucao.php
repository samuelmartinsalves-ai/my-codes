<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>

<body> 
    <?php

$arquivos = [];

$diretorio = new RecursiveDirectoryIterator('.', RecursiveDirectoryIterator::SKIP_DOTS);
$iterador = new RecursiveIteratorIterator($diretorio);
$phpFiles = new RegexIterator($iterador, '/\.php$/i');

foreach ($phpFiles as $arquivo) {
    $arquivos[] = $arquivo->getPathname(); // Caminho completo do arquivo
}

foreach ($arquivos as $arquivo) {
    echo "🛠️ Processando $arquivo...<br>";

    $conteudo = file_get_contents($arquivo);
    $original = $conteudo;

    // Faz backup antes de alterar
    $backup = $arquivo . '.bak';
    if (!file_exists($backup)) {
        copy($arquivo, $backup);
        echo "🔐 Backup salvo: $backup<br>";
    }

    // 1. Remove o bloco <div id="gabarito" ... </div>
    $conteudo = preg_replace(
        '#<div id="gabarito"[^>]*?>.*?</div>\s*#is',
    '',
    $conteudo
    );

    // 2. Remove a linha com <?php include_once('../componentes/gabarito.php'); 
    $conteudo = preg_replace(
        '#<\?php\s+include_once\s*\(\s*[\'"]\.\./componentes/gabarito\.php[\'"]\s*\);\s*\?>#i',
    '',
    $conteudo
    );

    // Salvar se houve mudança
    if ($conteudo !== $original) {
    file_put_contents($arquivo, $conteudo);
    echo "✅ Alterações salvas em $arquivo<br>";
    } else {
    echo "⚠️ Nenhuma alteração detectada em $arquivo<br>";
    }
    }

</body>

</html>
