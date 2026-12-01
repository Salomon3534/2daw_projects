import csv

with open("csv/files/estudiantes.csv", newline="", encoding="utf-8") as archivo:
    lector = csv.DictReader(archivo)
    for estudiante in lector:
        nota = float(estudiante["nota"])
        if nota >= 50:
            print(f'{estudiante["nombre"]} - {estudiante["nota"]}')
