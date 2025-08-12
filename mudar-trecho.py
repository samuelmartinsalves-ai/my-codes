import os

dir_base = os.path.abspath('../../projetoagathaedu.com.br/public/app/mapas-mentais/')  # Diretório base (pode mudar para outro)
buscar = "agathaedu"
substituir = "elisa"
extensoes_validas = ['php']

def percorrer_e_alterar(pasta, buscar, substituir, extensoes_validas):
    for root, dirs, files in os.walk(pasta):
        for arquivo in files:
            ext = arquivo.split('.')[-1].lower()
            if ext in extensoes_validas:
                caminho_arquivo = os.path.join(root, arquivo)
                with open(caminho_arquivo, 'r', encoding='utf-8') as f:
                    conteudo = f.read()
                if buscar in conteudo:
                    conteudo_novo = conteudo.replace(buscar, substituir)
                    with open(caminho_arquivo, 'w', encoding='utf-8') as f:
                        f.write(conteudo_novo)
                    print(f"[ALTERADO] {caminho_arquivo}")

print("Iniciando o processo...")
percorrer_e_alterar(dir_base, buscar, substituir, extensoes_validas)
print("Processo concluído.")
