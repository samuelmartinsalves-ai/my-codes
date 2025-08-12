import os
import shutil

# Diretório base (onde começar a procurar os .bak)
dir_base = os.path.abspath('.')  
apagar_backup = False  # coloque True se quiser apagar os .bak depois de restaurar

def restaurar_bak(pasta):
    restaurados = []
    for root, dirs, files in os.walk(pasta):
        for nome in files:
            if nome.endswith('.bak'):
                caminho_bak = os.path.join(root, nome)
                caminho_original = os.path.join(root, nome[:-4])  # remove .bak
                try:
                    shutil.copy2(caminho_bak, caminho_original)
                    restaurados.append(caminho_original)
                    print(f"[RESTAURADO] {caminho_original}")
                    if apagar_backup:
                        os.remove(caminho_bak)
                except Exception as e:
                    print(f"[ERRO] {caminho_bak} -> {e}")
    return restaurados

if __name__ == "__main__":
    print("Iniciando restauração...")
    restaurados = restaurar_bak(dir_base)
    print(f"Concluído. Arquivos restaurados: {len(restaurados)}")
