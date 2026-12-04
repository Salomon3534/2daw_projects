import csv

with open("csv/files/estudiantes.csv", newline="", encoding="utf-8") as archivo:
    lector = csv.DictReader(archivo)
    for estudiante in lector:
        nombre = estudiante["nombre"]
        nota = float(estudiante["nota"])

        if nota >= 50:
            print(f"{nombre} - {nota}")