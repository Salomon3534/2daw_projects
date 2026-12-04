import csv

ventas = []

with open("csv/files/ventas.csv", newline="", encoding="utf-8") as archivo:
    lector = csv.DictReader(archivo)

    for venta in lector:
        cantidad = int(venta["cantidad"])
        precio = float(venta["precio_unitario"])
        venta["total"] = cantidad * precio
        ventas.append(venta)

columnas = ["id", "producto", "cantidad", "precio_unitario", "total"]

with open("csv/files/ventas_totales.csv", "w", newline="", encoding="utf-8") as archivo:
    escritor = csv.DictWriter(archivo, fieldnames=columnas)
    escritor.writeheader()
    escritor.writerows(ventas)

print("Archivo ventas_totales.csv creado.")