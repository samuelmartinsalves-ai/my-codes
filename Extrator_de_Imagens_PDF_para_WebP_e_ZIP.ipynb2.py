# Instalar bibliotecas necessárias
!pip install pymupdf pillow

import fitz  # PyMuPDF
import os
from PIL import Image
import io
import shutil
from google.colab import files

# --- 1. Upload de múltiplos PDFs ---
print("Faça upload de um ou mais arquivos PDF:")
uploaded = files.upload()

# --- 2. Pasta raiz para todas as imagens ---
pasta_raiz = "todas_as_imagens_webp"
os.makedirs(pasta_raiz, exist_ok=True)

contador_total = 0

for arquivo_pdf in uploaded.keys():
    print(f"\n📄 Processando: {arquivo_pdf}")

    # Criar subpasta para este PDF (sem extensão)
    nome_base = os.path.splitext(arquivo_pdf)[0]
    pasta_pdf = os.path.join(pasta_raiz, nome_base)
    os.makedirs(pasta_pdf, exist_ok=True)

    # Abrir PDF
    doc = fitz.open(arquivo_pdf)
    contador_local = 0

    for pagina_num in range(len(doc)):
        pagina = doc[pagina_num]
        imagens = pagina.get_images(full=True)

        for img_index, img in enumerate(imagens):
            xref = img[0]
            base_imagem = doc.extract_image(xref)
            imagem_bytes = base_imagem["image"]
            imagem_pil = Image.open(io.BytesIO(imagem_bytes))

            # Nome do arquivo imagem
            nome_arquivo = f"{pasta_pdf}/pagina{pagina_num+1}_img{img_index+1}.webp"
            imagem_pil.save(nome_arquivo, format="WEBP")
            contador_local += 1
            contador_total += 1

    print(f"🖼️ {contador_local} imagens extraídas de {arquivo_pdf}")

# --- 3. Compactar a pasta raiz ---
zip_name = "imagens_todas_provas"
shutil.make_archive(zip_name, 'zip', pasta_raiz)
print(f"\n📦 Arquivo ZIP criado: {zip_name}.zip com {contador_total} imagens.")

# --- 4. Download do ZIP ---
files.download(f"{zip_name}.zip")
 