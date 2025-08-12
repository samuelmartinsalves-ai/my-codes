import os
from PIL import Image

# Extensões de imagem válidas
EXTENSOES_VALIDAS = ('.png', '.jpg', '.jpeg')

# Caminho da pasta base (modifique conforme necessário)
PASTA_BASE = '../../redescobrindoosvales.tur.br/distribuicao/imagens/vale-do-mucuri/microrregiao-de-teofilo-otoni/teofilo-otoni-2/mapa/'

# Contadores globais
contador_convertidas = 0
contador_puladas = 0
contador_erros = 0
contador_total = 0

def converter_para_webp(caminho_arquivo):
    global contador_convertidas, contador_puladas, contador_erros

    nome_base, _ = os.path.splitext(caminho_arquivo)
    novo_caminho = nome_base + '.webp'

    # Evita reconversão se o .webp já existir
    if os.path.exists(novo_caminho):
        print(f'[🟡] Já convertido: {novo_caminho}')
        contador_puladas += 1
        return

    try:
        with Image.open(caminho_arquivo) as img:
            img.save(novo_caminho, 'webp', quality=100)
            print(f'[✅] Convertido: {caminho_arquivo} → {novo_caminho}')
            contador_convertidas += 1
    except Exception as e:
        print(f'[❌] Erro ao converter {caminho_arquivo}: {e}')
        contador_erros += 1

def percorrer_pastas(pasta):
    global contador_total
    for raiz, _, arquivos in os.walk(pasta):
        for arquivo in arquivos:
            if arquivo.lower().endswith(EXTENSOES_VALIDAS):
                contador_total += 1
                caminho_completo = os.path.join(raiz, arquivo)
                converter_para_webp(caminho_completo)

if __name__ == '__main__':
    if not os.path.exists(PASTA_BASE):
        print(f"[❌] A pasta especificada não existe: {PASTA_BASE}")
    else:
        print(f"[🔍] Iniciando conversão na pasta: {PASTA_BASE}")
        percorrer_pastas(PASTA_BASE)

        # Evita divisão por zero
        porcentagem = (contador_convertidas / contador_total * 100) if contador_total > 0 else 0

        print("\n📊 RESUMO DA CONVERSÃO")
        print(f"📂 Total de imagens encontradas: {contador_total}")
        print(f"✅ Convertidas: {contador_convertidas}")
        print(f"🟡 Já existiam: {contador_puladas}")
        print(f"❌ Erros: {contador_erros}")
        print(f"📈 Percentual convertido: {porcentagem:.2f}%")
        print("[✔️] Conversão concluída.")
