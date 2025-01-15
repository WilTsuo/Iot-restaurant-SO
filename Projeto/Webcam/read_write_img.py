# #codigo pra tirar a foto
import cv2

camera = cv2.VideoCapture(0)#Original
print("\nSorria para a foto!") #Custom
print("Prima [S] para tirar a foto:") #custom
key = input("Insira a sua resposta: ")
if key == 's': #Original
    cv2.waitKey(500)#Original
    ret, image = camera.read()#Original
    print("\nResultado da Camera=" + str(ret))#Original
    cv2.imwrite('Projeto/img/webcam_output/webcam_foto.png', image)#Original
    print("\nFoto tirada com sucesso!!!") #Custom
    camera.release()#Original
else:
    print("Foto não foi tirada!")
    
#Transforma em cinza
print("\nA converter imagem!!!") #Custom
img = cv2.imread('Projeto/img/webcam_output/webcam_foto.png',0) #Original
print("Prima [S] para converter em cinzento ou outra tecla para manter como está:") #custom

key = input("Insira a sua resposta: ")
if key == 's': #Original
    cv2.imwrite('Projeto/img/webcam_output/webcam_foto_gray.png',img) #Original
    print("\nImagem convertida com sucesso!!!!") #Custom
else:
    print("A manter o tipo de imagem original!") #Custom
cv2.destroyAllWindows()#Original

#======================================================================================================================================
#Codigo original de tirar foto
# import cv2

# camera = cv2.VideoCapture(0)
# ret, image = camera.read()
# print("Resultado da Camera=" + str(ret))
# cv2.imwrite('opencv_image.png', image)
# camera.release()
# cv2.destroyAllWindows()


#Codigo original de transformar img em cinza
# import cv2 as cv

#img = cv.imread('opencv_image.png',0)
#cv.imsgow('Imagem',img)
#cv.waitKey(50000)
#cv.imwrite('opencv_image_gray.png',img)
#cv.destroyAllwindows()