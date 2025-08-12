<?php

$diretorio = '../../projetoagathaedu.com.br/public/dist/css/'; // Altere para o caminho do seu diretório

$arquivos = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($diretorio));

foreach ($arquivos as $arquivo) {
    if ($arquivo->isFile() && pathinfo($arquivo, PATHINFO_EXTENSION) === 'css') {

        $conteudo = file_get_contents($arquivo);

        // Minificação básica: remove comentários, espaços extras, quebras de linha e tabs
        $conteudoMinificado = preg_replace('!/\*.*?\*/!s', '', $conteudo); // remove comentários /* */
        $conteudoMinificado = preg_replace('/\s+/', ' ', $conteudoMinificado); // substitui múltiplos espaços por um só
        $conteudoMinificado = preg_replace('/\s*([{};:,])\s*/', '$1', $conteudoMinificado); // remove espaços antes/depois de chaves, dois-pontos, etc.
        $conteudoMinificado = str_replace([';}', "\n", "\r", "\t"], ['}', '', '', ''], $conteudoMinificado); // remove quebras de linha e tabs

        file_put_contents($arquivo, $conteudoMinificado);
        echo "✅ Minificado: " . $arquivo . "<br>";
    }
}

echo "Todos os arquivos CSS foram minificados com sucesso!";
?>
 