import csv

precios = {}

with open("csv/files/productos.csv", newline="", encoding="utf-8") as archivo:
    lector = csv.DictReader(archivo)
    for fila in lector:
        precios[fila["id"]] = fila["precio"]

with open("csv/files/productos2.csv", newline="", encoding="utf-8") as archivo:
    productos = list(csv.DictReader(archivo))

with open("csv/files/catalogo.csv", "w", newline="", encoding="utf-8") as archivo:
    escritor = csv.DictWriter(archivo, fieldnames=["id", "nombre", "precio"])
    escritor.writeheader()

    for producto in productos:
        if producto["id"] in precios:
            producto["precio"] = precios[producto["id"]]
            escritor.writerow(producto)