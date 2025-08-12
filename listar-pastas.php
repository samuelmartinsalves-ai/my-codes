  <?php
// Caminho da pasta "matematica"
$pasta = '../../projetoagathaedu.com.br/privado/projetosophia.com.br/public/sitemap/';

// Verifica se a pasta existe
if (is_dir($pasta)) {
    // Abre a pasta
    if ($handle = opendir($pasta)) {
        // Percorre os arquivos dentro da pasta
        while (false !== ($arquivo = readdir($handle))) {
            // Verifica se o arquivo tem a extensão ".php"
            if (pathinfo($arquivo, PATHINFO_EXTENSION) == 'xml') {
                // Extrai o nome do arquivo (sem extensão)
                $nomeArquivo = pathinfo($arquivo, PATHINFO_FILENAME);
                echo "Nome do arquivo: $nomeArquivo\n<br>";
            }
        }
        // Fecha a pasta
        closedir($handle);
    }
} else {
    echo "A pasta 'matematica' não existe.\n";
}
?>
 
<?php
// Caminho da pasta principal
$pasta = '../../criar-paginas/matematica/resolucao-biologia/app/';

// Verifica se a pasta existe
if (is_dir($pasta)) {
    // Abre a pasta
    if ($handle = opendir($pasta)) {
        echo "Pastas encontradas:\n<br>";
        
        // Percorre os itens dentro da pasta
        while (false !== ($item = readdir($handle))) {
            // Ignora "." e ".."
            if ($item !== '.' && $item !== '..') {
                // Verifica se o item é uma pasta
                if (is_dir($pasta . '/' . $item)) {
                    echo "Nome da pasta: $item\n<br>";
                }
            }
        }
        // Fecha a pasta
        closedir($handle);
    }
} else {
    echo "A pasta '$pasta' não existe.\n";
}
?>
