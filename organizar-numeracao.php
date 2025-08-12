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

$diretorio = '.'; // Raiz para busca
$arquivos = listarArquivosPHP($diretorio);

foreach ($arquivos as $arquivo) {
    $htmlOriginal = file_get_contents($arquivo);
    $html = $htmlOriginal;

    // Captura todos os <p> com numeração tipo "xx. (Enem ...)"
    preg_match_all('/<p>\s*(\d{1,2})\. *\((Enem.*?)\)/i', $html, $matches, PREG_OFFSET_CAPTURE);

    $totalEncontradas = count($matches[0]);
    $precisaCorrigir = false;

    // Verifica se as numerações estão corretas
    for ($i = 0; $i < $totalEncontradas; $i++) {
        $numeroLido = (int)$matches[1][$i][0];
        $numeroEsperado = $i + 1;
        if ($numeroLido !== $numeroEsperado) {
            $precisaCorrigir = true;
            break;
        }
    }

    if (!$precisaCorrigir) {
        echo "✅ Pulando (já correto): $arquivo\n<br>";
        continue;
    }

    echo "✏️ Corrigindo: $arquivo\n<br>";

    // Faz backup .bak
    copy($arquivo, $arquivo . '.bak');

    // Corrige as numerações
    for ($i = 0; $i < $totalEncontradas; $i++) {
        $numeroNovo = str_pad($i + 1, 2, '0', STR_PAD_LEFT);
        $ano = $matches[2][$i][0];
        $trechoOriginal = $matches[0][$i][0];
        $trechoCorrigido = "<p>$numeroNovo. ($ano)";
        $html = str_replace($trechoOriginal, $trechoCorrigido, $html);
    }

    // Salva o arquivo corrigido
    file_put_contents($arquivo, $html);
}

echo "\n✔️ Verificação e correção concluídas em todos os arquivos.\n";
?>
