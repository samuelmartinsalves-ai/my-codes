
// Lista de nomes de pastas
$folders = [
    'resolucao', 'alberteinstein', 'fmj', 'famema', 'fatec', 'famerp', 'espm', 
    'fmp', 'fuvest', 'santa', 'unesp', 'unicamp', 'uerj', 'ufu', 'acafe', 
    'ufpr', 'ufrgs', 'uece', 'uema', 'ita', 'espcex', 'afa', 'ime', 'uea', 
    'uea-sis', 'cederj', 'unioeste'
];

// Caminho base onde as pastas serão criadas
$base_path = 'prova-completa/';

// Loop para criar as pastas
foreach ($folders as $folder) {
    $full_path = $base_path . $folder;
    if (!file_exists($full_path)) {
        mkdir($full_path, 0777, true);
        echo "Pasta '$folder' criada com sucesso!\n";
    } else {
        echo "A pasta '$folder' já existe.\n";
    }
}

  



MD combinatoria
MD argand-gauss
MD binomio-de-newton

MD conjuntos-numericos-2
MD conjuntos-numericos

MD determinantes
MD equacoes-do-primeiro-grau
MD equacoes-do-segundo-grau
MD equacoes-do-terceiro-grau
MD equacoes-irracionais-biquadrada
MD equacoes-polinomiais-ou-algebricas
MD fracoes-algebricas
MD funcao-bijetora
MD funcao-composta
MD funcao-exponencial
MD funcao-inversa
MD funcao-logaritmica
MD funcao-modular
MD funcao-par-e-funcao-impar
MD funcao-afim
MD funcao-quadratica
MD funcoes
MD grandezas-proporcionais
MD inequacao-do-primeiro-grau
MD inequacao-do-segundo-grau

MD logaritmo
MD matematica-financeira
MD matrizes
MD numeros-complexos
MD polinomios-divisao
MD polinomios
MD porcentagem
MD probabilidade
MD pa
MD pg
MD regra-de-tres
MD relacoes-de-girard
MD sistemas-equacoes
MD sistemas-lineares

MD combinacao


MD permutacao
MD pfc-2

MD pfc-1


MD expressoes-algebricas
MD expressoes-numericas
MD fatoracao-e-produtos-notaveis
MD fracoes

MD mdc-mmc
MD multiplos-e-divisores
MD numeros-decimais
MD numeros-primos-e-compostos

MD potenciacao
MD radiciacao
MD sistema-binario-ou-de-base-2
MD sistemas-de-numeracao


MD estatistica

MD media-aritmetica
MD media-ponderada





MD juros-composto
MD juros-simples


MD porcentagem

MD alinhamentos-de-pontos

MD circunferencia-e-reta
MD circunferencia-no-plano-cartesiano
MD conicas

MD distancia-entre-dois-pontos
MD equacao-da-reta

MD plano-cartesiano

MD ponto-medio-e-baricentro
MD vetores



MD cilindros
MD cone
MD cubos

MD esferas

MD paralelepipedo
MD piramides

MD poliedros
MD prismas


MD angulos

MD circulo-e-circunferencia
MD dados


MD losango
MD paralelogramos

MD poligonos-regulares
MD poligonos
MD quadrilateros
MD retangulo
MD trapezio
MD triangulos




MD equacao-matricial

MD matriz-elementos-internos
MD matriz-inversa
MD matriz-ortogonal
MD matriz-transposta




MD derivada
MD integral

MD limite-derivada-e-integral
MD limite


MD ciclos-trigonometricos

MD equacoes-trigonometricas
MD funcoes-trigonometricas

MD lei-dos-senos-e-cossenos
MD operacoes-com-arcos

MD razoes-trigonometricas
MD semelhanca-de-triangulos
MD triangulo-retangulo
