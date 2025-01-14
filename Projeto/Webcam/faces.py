import cv2
import sys
import time
from face_detection import crop_faces

try:
    while True:
        print("\n\n***NOVA CAPTURA DE IMAGEM *** :)")
        print("\nPrima ESC na janela gráfica para capturar a face")
        print("Prima CTRL+C na linha de comando para terminar o programa")
        fa=crop_faces()
        print("A gravar a imagem faces.jpg")
        cv2.imwrite("Projeto/img/webcam_output/face.png", fa)
        print("A aguardar 5 segundos até nova captura ou CTRL+C para terminar")
        time.sleep(5)
except KeyboardInterrupt:
    print("Programa terminado pelo utilizador")

except:
    print("Erro ao capturar imagem da webcam", sys.exc_info())

finally:
    print("Fim do programa")
    cv2.destroyAllWindows()