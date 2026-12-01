import csv

with open("./csv_files/productos.csv", newline="", encoding="utf-8") as archivo:
    lector = csv.DictReader(archivo)
    for producto in lector:
        if float(producto["precio"]) > 50:
            print(f'{producto["nombre"]} - {producto["precio"]} €')
