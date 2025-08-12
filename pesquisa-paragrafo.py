from bs4 import BeautifulSoup
import webbrowser

# Lê o arquivo HTML salvo localmente (resultado da execução do PHP)
with open("../../projetoagathaedu.com.br/public/questoes-enem/resolucao-linguagens/simulado/achar.php", "r", encoding="utf-8") as f:
    html = f.read()

soup = BeautifulSoup(html, "html.parser")

# Coleta o primeiro parágrafo de cada questão
divs_questoes = soup.find_all("div", class_="questoes-enem-vestibular")

for i, div in enumerate(divs_questoes, start=1):
    paragrafo = div.find_all("p")
    for p in paragrafo:
        texto = p.get_text(strip=True)
        if texto:
            print(f"Questão {i}: {texto}")
            busca = "https://www.google.com/search?q=" + texto.replace(" ", "+")
            webbrowser.open_new_tab(busca)
            break