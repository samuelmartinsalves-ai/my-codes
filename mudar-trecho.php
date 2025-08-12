<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
   <?php
$dirBase = __DIR__; // Caminho base (pode mudar para outro)
$buscar = "projetoagathaedu";
$substituir = "projetoelisa";

// Extensões de arquivos que serão alterados
$extensoesValidas = ['php', 'html', 'txt', 'js', 'css'];

// Função para percorrer recursivamente
function percorrerEAlterar($pasta, $buscar, $substituir, $extensoesValidas) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($pasta, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $arquivo) {
        if ($arquivo->isFile()) {
            $ext = strtolower(pathinfo($arquivo->getFilename(), PATHINFO_EXTENSION));
            if (in_array($ext, $extensoesValidas)) {
                $conteudo = file_get_contents($arquivo->getPathname());
                if (strpos($conteudo, $buscar) !== false) {
                    $conteudo = str_replace($buscar, $substituir, $conteudo);
                    file_put_contents($arquivo->getPathname(), $conteudo);
                    echo "[ALTERADO] " . $arquivo->getPathname() . PHP_EOL;
                }
            }
        }
    }
}

// Executa
percorrerEAlterar($dirBase, $buscar, $substituir, $extensoesValidas);

echo "Processo concluído.\n";?>
    
</body>
</html>  