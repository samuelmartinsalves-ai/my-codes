<?php

function listarArquivosPHP($pasta) {
    $arquivos = [];
    $iterador = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($pasta)
    );

    foreach ($iterador as $arquivo) {
        if ($arquivo->isFile() && strtolower($arquivo->getExtension()) === 'php') {
            $arquivos[] = $arquivo->getRealPath();
        }
    }

    return $arquivos;
}

$arquivos = listarArquivosPHP('.'); // Começa na pasta atual

foreach ($arquivos as $arquivo) {
    $conteudo = file_get_contents($arquivo);
    $original = $conteudo;

    // 1. Remove bloco após </ol> até </div> final
    $conteudo = preg_replace(
        '#</ol>\s*<div class="resposta-opcao">.*?</div>\s*<div class="resposta-texto">.*?</div>\s*<div class="yt-lazyload".*?</div>\s*</div>#is',
        '</ol>' . PHP_EOL . '</div>',
        $conteudo
    );

      // 2. Remove " - Resolução" da atribuição $assunto, preservando os includes
$conteudo = preg_replace_callback(
    '/<\?php\s*\$assunto\s*=\s*\'(.*?)\'\s*;\s*(.*?)\?>/is',
    function ($matches) {
        $assuntoLimpo = preg_replace('/\s*-\s*Resolução$/i', '', $matches[1]);
        return "<?php \$assunto = '" . $assuntoLimpo . "'; " . $matches[2] . "?>";
    },
    $conteudo
);

    // 3. Troca a <div class="questoes-enem-vestibular"> por <div class="questoes-enem-vestibular">
    $conteudo = str_replace(
        '<div class="questoes-enem-vestibular">',
        '<div class="questoes-enem-vestibular">',
        $conteudo
    );

    // Salvar somente se houver alterações
    if ($conteudo !== $original) {
        copy($arquivo, $arquivo . '.bak'); // Cria backup
        file_put_contents($arquivo, $conteudo);
        echo "✅ Alterado: $arquivo\n";
    } else {
        echo "⚠️ Sem alterações: $arquivo\n";
    }
}

echo "\n✔️ Finalizado com sucesso.\n";
?>
 