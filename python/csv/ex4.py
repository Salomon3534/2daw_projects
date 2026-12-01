import csv

with open("csv/files/clientes.csv", newline="", encoding="utf-8") as archivo:
    lector = csv.DictReader(archivo)
    clientes_limpios = []

    for cliente in lector:
        nombre = cliente["nombre"].strip().capitalize() if cliente["nombre"] else ""
        email = cliente["email"].strip() if cliente["email"] else ""

        if nombre and email:
            cliente["nombre"] = nombre
            cliente["email"] = email
            clientes_limpios.append(cliente)

with open("clientes_limpios.csv", mode="w", newline="", encoding="utf-8") as archivo_salida:
    campos = ["id", "nombre", "email"]
    escritor = csv.DictWriter(archivo_salida, fieldnames=campos)
    escritor.writeheader()
    escritor.writerows(clientes_limpios)