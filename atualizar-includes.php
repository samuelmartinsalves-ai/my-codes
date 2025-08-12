<?php

// Defina o diretório onde estão os arquivos a serem alterados
$diretorio = 'resolucao-portugues/'; // Altere para o caminho correto

// Busca todos os arquivos PHP no diretório e subdiretórios
$arquivos = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($diretorio));

foreach ($arquivos as $arquivo) {
    if ($arquivo->isFile() && pathinfo($arquivo, PATHINFO_EXTENSION) === 'php') {
        // Lê o conteúdo do arquivo
        $conteudo = file_get_contents($arquivo);

        // Substituições para remover e alterar includes
        $conteudo = preg_replace(
            [
                "#include_once\(\s*'../../../include/app/questoes-vestibulares.php'\s*\);#"
            ],
            [
                "include_once('../../include/app/questoes-vestibulares.php');"
            ],
            $conteudo
        );

        // Escreve o conteúdo atualizado no arquivo
        file_put_contents($arquivo, $conteudo);
        echo "Arquivo atualizado: " . $arquivo . "\n";
    }
}

echo "Alterações concluídas!";

?>

