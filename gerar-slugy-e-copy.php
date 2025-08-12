<?php
function slugify($text) {
    // Tabela manual de conversão de acentos
    $map = [
        'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a',
        'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
        'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
        'ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o',
        'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
        'ç'=>'c',
        'Á'=>'a','À'=>'a','Ã'=>'a','Â'=>'a','Ä'=>'a',
        'É'=>'e','È'=>'e','Ê'=>'e','Ë'=>'e',
        'Í'=>'i','Ì'=>'i','Î'=>'i','Ï'=>'i',
        'Ó'=>'o','Ò'=>'o','Õ'=>'o','Ô'=>'o','Ö'=>'o',
        'Ú'=>'u','Ù'=>'u','Û'=>'u','Ü'=>'u',
        'Ç'=>'c'
    ];
    $text = strtr($text, $map);                         // remove acentos
    $text = preg_replace('~[^a-zA-Z0-9]+~', '-', $text); // troca espaços e símbolos por hífen
    $text = strtolower(trim($text, '-'));                // tudo minúsculo, remove hífens extras
    return $text;
}

$temas = [
    'Eutrofização',
    'Poluição',
    'Poluição: Biorremediação e Fitorremediação',
    'Poluição: Bioindicadores e Bioacumulação',
    'Poluição: Gestão de Resíduos e Reciclagem',
    'Poluição: Poluição por Plásticos e Petróleo',
    'Poluição: Energia e Impactos Ambientais',
    'Poluição: Contaminação Química e Atmosférica',
    'Poluição: Biodegradação de Materiais',
    'Relações Ecológicas: Predação',
    'Relações Ecológicas: Mutualismo / Comensalismo / Protocooperação',
    'Relações Ecológicas: Competição',
    'Relações Ecológicas: Parasitismo',
    'Relações Ecológicas: Controle Biológico',
    'Ciclo do Nitrogênio',
    'Ciclo do Carbono',
    'Ciclo do Enxofre  e Ciclo do Fósforo'
];

foreach ($temas as $tema) {
    $slug = slugify($tema);
    echo 'echo copy("base.php", "' . $slug . '.php");<br>';
}
?>
