# Instalar as libs necessárias
!pip install pymupdf pillow

import fitz  # PyMuPDF
import os
from PIL import Image
import io
import shutil
from google.colab import files

# --- 1. Upload do arquivo PDF ---
print("Faça upload do arquivo PDF:")
uploaded = files.upload()

# Pegando o nome do arquivo enviado (o primeiro)
arquivo_pdf = list(uploaded.keys())[0]
print(f"Arquivo recebido: {arquivo_pdf}")

# --- 2. Criar pasta para salvar imagens convertidas ---
pasta_imagens = "imagens_extraidas_webp"
os.makedirs(pasta_imagens, exist_ok=True)

# --- 3. Abrir PDF e extrair imagens convertendo para WebP ---
doc = fitz.open(arquivo_pdf)

contador = 0
for pagina_num in range(len(doc)):
    pagina = doc[pagina_num]
    imagens = pagina.get_images(full=True)
    print(f"Página {pagina_num+1} tem {len(imagens)} imagens.")

    for img_index, img in enumerate(imagens):
        xref = img[0]
        base_imagem = doc.extract_image(xref)
        imagem_bytes = base_imagem["image"]

        # Abrir com PIL
        imagem_pil = Image.open(io.BytesIO(imagem_bytes))

        # Nome arquivo webp
        nome_arquivo = f"{pasta_imagens}/pagina{pagina_num+1}_img{img_index+1}.webp"

        # Salvar em webp
        imagem_pil.save(nome_arquivo, format="WEBP")
        print(f"[✓] Imagem convertida e salva: {nome_arquivo}")
        contador += 1

print(f"\nTotal de imagens extraídas e convertidas: {contador}")

# --- 4. Calcular tamanho total ---
tamanho_total = 0
for nome_arquivo in os.listdir(pasta_imagens):
    caminho = os.path.join(pasta_imagens, nome_arquivo)
    if os.path.isfile(caminho):
        tamanho_total += os.path.getsize(caminho)

print(f"Tamanho total das imagens: {tamanho_total / (1024*1024):.2f} MB")

# --- 5. Compactar pasta em ZIP ---
zip_name = "imagens_extraidas_webp"
shutil.make_archive(zip_name, 'zip', pasta_imagens)
print(f"\nArquivo ZIP criado: {zip_name}.zip")

# --- 6. Forçar download do ZIP ---
files.download(f"{zip_name}.zip")
