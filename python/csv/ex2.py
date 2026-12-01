import csv

with open("./csv_files/ventas.csv", newline="", encoding="utf-8") as entrada:
    lector = csv.DictReader(entrada)
    columnas = list(lector.fieldnames or []) + ["total"]

    with open("./csv_files/ventas_totales.csv", "w", newline="", encoding="utf-8") as salida:
        escritor = csv.DictWriter(salida, fieldnames=columnas)
        escritor.writeheader()

        for venta in lector:
            cantidad = int(venta["cantidad"])
            precio = float(venta["precio_unitario"])
            venta["total"] = cantidad * precio
            escritor.writerow(venta)

print("Archivo ventas_totales.csv creado.")
