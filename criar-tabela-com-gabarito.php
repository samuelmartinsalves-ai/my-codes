<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php
function listarArquivos($pasta) {
    $todos = [];
    $itens = scandir($pasta);

    foreach ($itens as $item) {
        if ($item === '.' || $item === '..') continue;
        $caminho = $pasta . '/' . $item;
        if (is_dir($caminho)) {
            $todos = array_merge($todos, listarArquivos($caminho));
        } elseif (preg_match('/\.(php|html)$/i', $item)) {
            $todos[] = $caminho;
        }
    }

    return $todos;
}

$diretorio = '../../projetoagathaedu.com.br/public/questoes-enem/linguagens/educacao-fisica';
$arquivos = listarArquivos($diretorio);

foreach ($arquivos as $caminho) {
    $conteudo = file_get_contents($caminho);

    // Extrair todas as letras-resposta das questões
    preg_match_all('/<div class="resposta-questoes-enem-vestibular">.*?<strong>Resposta:\s*<\/strong>\s*([A-E])\s*<\/p>/is', $conteudo, $matches);
    $respostas = $matches[1];

    if (count($respostas) === 0) {
        echo "⚠️ Nenhuma resposta encontrada no arquivo: $caminho\n";
        continue;
    }

    // Criar a estrutura do novo gabarito
    $novaTabela = "<div id=\"gabarito\" style=\"display:none\">\n\n";
    $novaTabela .= "    <table id=\"tabela-respostas\">\n";
    $novaTabela .= "        <th>Gabarito </th>\n";
    $novaTabela .= "    </table>\n\n";
    $novaTabela .= "    <table id=\"tabela-respostas\">\n\n";

    for ($i = 0; $i < count($respostas); $i += 5) {
        $novaTabela .= "        <tr>\n";
        for ($j = 0; $j < 5; $j++) {
            $indice = $i + $j;
            if ($indice < count($respostas)) {
                $numero = str_pad($indice + 1, 2, '0', STR_PAD_LEFT);
                $novaTabela .= "            <td>$numero. {$respostas[$indice]} </td>\n";
            } else {
                $novaTabela .= "            <td></td>\n";
            }
        }
        $novaTabela .= "        </tr>\n";
    }

    $novaTabela .= "    </table>\n\n";
    $novaTabela .= "</div>\n\n";
    $novaTabela .= "<?php include_once('../componentes/gabarito.php');?>";

    // Verifica se já existe a div do gabarito
    if (strpos($conteudo, '<div id="gabarito"') === false) {
        // Insere antes do primeiro include_once (informacoes.php ou similares)
        $conteudoAtualizado = preg_replace(
            '/(<\?php\s+include_once\(\s*[\'"][^\'"]+[\'"]\s*\);)/i',
            $novaTabela . "\n\n$1",
            $conteudo,
            1
        );
    } else {
        // Se a estrutura já existir, você pode sobrescrever ou ignorar
        echo "⚠️ Gabarito já existe em: $caminho (ignorado)\n";
        continue;
    }

    // Backup do arquivo original
    copy($caminho, $caminho . '.bak');

    // Salvar a versão atualizada
    file_put_contents($caminho, $conteudoAtualizado);

    echo "✅ Gabarito inserido em: $caminho\n";
}
?>
 
</body>
</html>