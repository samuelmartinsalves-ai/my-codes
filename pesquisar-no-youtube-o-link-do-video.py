import os
from bs4 import BeautifulSoup
from youtube_search import YoutubeSearch

pasta = r"."  # Altere para sua pasta

for nome_arquivo in os.listdir(pasta):
    if nome_arquivo.endswith(".php"):
        caminho_arquivo = os.path.join(pasta, nome_arquivo)
        print(f"Processando {nome_arquivo}...")

        with open(caminho_arquivo, "r", encoding="utf-8") as f:
            html = f.read()

        soup = BeautifulSoup(html, "html.parser")

        divs_questoes = soup.find_all("div", class_="questoes-enem-vestibular")

        for div in divs_questoes:
            paragrafo = div.find_all("p")
            texto = None
            for p in paragrafo:
                t = p.get_text(strip=True)
                if t and not p.has_attr("class"):
                    texto = t
                    break
            if not texto:
                continue

            results = YoutubeSearch(texto, max_results=1).to_dict()
            if results:
                video_id = results[0]['id']
                print(f"  Questão: {texto[:30]}... -> vídeo ID: {video_id}")

                div_yt = div.find("div", class_="yt-lazyload")
                if div_yt:
                    div_yt['data-id'] = video_id
                else:
                    nova_div = soup.new_tag("div", **{"class": "yt-lazyload", "data-id": video_id, "data-thumb": ""})
                    div.append(nova_div)
            else:
                print(f"  Vídeo não encontrado para questão: {texto[:30]}...")

        novo_nome = nome_arquivo.replace(".php", "_com_videos.php")
        caminho_novo = os.path.join(pasta, novo_nome)
        with open(caminho_novo, "w", encoding="utf-8") as f:
            f.write(str(soup))

        print(f"Arquivo salvo como {novo_nome}\n")
