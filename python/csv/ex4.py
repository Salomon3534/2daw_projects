import csv

clientes_limpios = []

with open("csv/files/clientes.csv", newline="", encoding="utf-8") as archivo:
    lector = csv.DictReader(archivo)
    for cliente in lector:
        nombre = cliente["nombre"].strip().capitalize()
        email = cliente["email"].strip()

        if nombre and email:
            cliente["nombre"] = nombre
            cliente["email"] = email
            clientes_limpios.append(cliente)

with open("clientes_limpios.csv", "w", newline="", encoding="utf-8") as archivo:
    escritor = csv.DictWriter(archivo, fieldnames=["id", "nombre", "email"])
    escritor.writeheader()
    escritor.writerows(clientes_limpios)