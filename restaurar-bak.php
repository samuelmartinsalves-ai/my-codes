<?php
$arquivos_bak = glob("*.php.bak"); // todos os .bak na pasta

foreach ($arquivos_bak as $bak) {
    $original = preg_replace('/\.bak$/', '', $bak);

    if (!file_exists($original)) {
        echo "Arquivo original $original não existe. Pulando...\n";
        continue;
    }

    // Copia o .bak de volta para o .php original
    if (copy($bak, $original)) {
        echo "Restaurado: $original a partir de $bak\n";
    } else {
        echo "Erro ao restaurar $original\n";
    }
}
