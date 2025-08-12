<?php

$quimicaDir = __DIR__ . '/quimica';
$folders = [
    "ambiental", "atomistica", "cinetica", "componentes", "compostos-organicos",
    "dissolucao", "eletroquimica", "equilibrio", "estequiometrico", "estudo-da-materia",
    "estudo-dos-gases", "funcoes-organicas", "hidrocarbonetos", "inorganica",
    "interacoes-atomicas", "isomeria", "nuclear", "oxirreducao", "polimeros",
    "reacoes-organicas", "termoquimica"
];

foreach ($folders as $folder) {
    $source = __DIR__ . "/$folder";
    $destination = "$quimicaDir/$folder";
    
    if (is_dir($source)) {
        if (rename($source, $destination)) {
            echo "Movido: $folder para quimica\n";
        } else {
            echo "Erro ao mover: $folder\n";
        }
    } else {
        echo "Pasta não encontrada: $folder\n";
    }
}

?>
 