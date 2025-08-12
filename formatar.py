from bs4 import BeautifulSoup
import os

def formatar_questoes_html(input_file, output_file):
    with open(input_file, "r", encoding="utf-8") as f:
        soup = BeautifulSoup(f, "lxml")

    questoes_html = []

    # Encontra todos os blocos de questões
    blocos = soup.find_all("p")
    i = 0
    while i < len(blocos):
        p = blocos[i]
        if p.text.strip().startswith("0") or p.text.strip().startswith("1") or p.text.strip().startswith("2") or p.text.strip().startswith("3"):
            questao_html = '<div class="questoes-enem-vestibular">\n'

            # Título
            questao_html += '  <p><strong>ENEM 2015 – Química</strong></p>\n'

            # Enunciado
            while i < len(blocos) and not (blocos[i].name == 'ol'):
                questao_html += f"  <p>{blocos[i].text.strip()}</p>\n"
                i += 1

            # Alternativas
            lista = soup.find_all("ol")[0]
            questao_html += '  <ol type="a">\n'
            for li in lista.find_all("li"):
                questao_html += f"    <li>{li.text.strip()}</li>\n"
            questao_html += '  </ol>\n'
            i += 1

            # Resposta e Resolução placeholders
            questao_html += '  <div class="resposta-opcao"><p><strong>Resposta:</strong> </p></div>\n'
            questao_html += '  <div class="resposta-texto"><p><strong>Resolução:</strong> </p></div>\n'

            questao_html += '</div>\n\n'
            questoes_html.append(questao_html)
        i += 1

    # Salva tudo
    with open(output_file, "w", encoding="utf-8") as f:
        f.write("\n".join(questoes_html))

    print(f"✅ Questões formatadas salvas em: {output_file}")


# Exemplo de uso:
formatar_questoes_html("pasta/questoes_brutas.html", "pasta/questoes_formatadas.html")
