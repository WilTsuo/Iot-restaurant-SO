import sys
import cv2
import requests
from requests import (post,get)

camera = cv2.VideoCapture(0)
delay = 100

url = 'http://localhost/2024-2025/IRSO%20-%20PHP/Projeto/dashboard.php'
url2 = 'http://localhost/2024-2025/IRSO%20-%20PHP/Projeto/api/api.php?nome=movimento'

def send_file(file):
    print("A enviar ficheiro para a web...")
    r = post(url, files=file)
    print(r.status_code, "--", r.text)
try:
    print("Prima CTRL + C para terminar")
    while True:
        resposta = get(url2)
        print("\n\nMovimento: ",(resposta.text))
        if (resposta.status_code == 200):
            if(resposta.text.lower() == "true"):
                print("A capturar image")
                print("--------------------")
                ret, image = camera.read()
                print("Resulatado da Camera" + str(ret))
                print("A gravar imagem em disco")
                cv2.imwrite("Projeto/img/webcam_output/webcam.png", image)
                file = {'imagem': open('Projeto/img/webcam_output/webcam.png', 'rb')}
                send_file(file)
        print("Proxima captura de imagem dentro de " + str(delay/1000) + " segundos")
        cv2.waitKey(delay)
except KeyboardInterrupt:
    print("Programa terminado pelo utilizador")

except:
    print("Erro ao capturar imagem da webcam", sys.exc_info())

finally:
    print("Fim do programa")
    camera.release()
    cv2.destroyAllWindows()
    