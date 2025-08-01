import mysql.connector
import pandas as pd
import os

# Conexión a la base de datos
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="tecnosoluciones"
)

# Consulta de los datos
query = "SELECT nombre, apellido, correo, telefono, ciudad, distrito, edad FROM clientes"
df = pd.read_sql(query, conn)

# Ruta donde se guardará el Excel (en la misma carpeta que este script)
excel_path = os.path.join(os.path.dirname(__file__), 'clientes.xlsx')
df.to_excel(excel_path, index=False)

conn.close()
print("Excel generado correctamente en", excel_path) 