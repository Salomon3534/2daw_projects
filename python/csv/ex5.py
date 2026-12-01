import csv


with(open("csv/files/productos2.csv", newline="", encoding="utf-8") as productos_archivo,
     open("csv/files/productos.csv", newline="", encoding="utf-8") as precios_archivo):
    
    productos = csv.DictReader(productos_archivo)
    precios = csv.DictReader(precios_archivo)


    precios_dict = {fila["id"]: fila["precio"] for fila in precios}


    with open("csv/files/catalogo.csv", mode="w", newline="", encoding="utf-8") as catalogo_archivo:
        campos = ["id", "nombre", "precio"]
        escritor = csv.DictWriter(catalogo_archivo, fieldnames=campos)
        escritor.writeheader()

        for producto in productos:
            id_producto = producto["id"]
            if id_producto in precios_dict:
                producto["precio"] = precios_dict[id_producto]
                escritor.writerow(producto)