import pandas as pd
import matplotlib.pyplot as plt
import seaborn as sns
from sqlalchemy import create_engine

# Conexión
engine = create_engine('mysql+pymysql://root:@localhost/tecnosoluciones')
df = pd.read_sql('SELECT * FROM clientes', con=engine)

# Mostrar todos los registros
print("\nClientes registrados:")
print(df.to_string(index=False))

# Estadísticas
print("\nEstadísticas de edad:")
print(df['edad'].describe())

# --- HISTOGRAMA DE EDADES ---
plt.figure(figsize=(8, 5))
counts, bins, patches = plt.hist(df['edad'], bins=10, color='skyblue', edgecolor='black')

# Añadir etiquetas
for count, patch in zip(counts, patches):
    if count > 0:
        plt.text(patch.get_x() + patch.get_width()/2, count + 0.3, int(count), 
                 ha='center', fontsize=10, color='black')

plt.title('Distribución de clientes según edad')
plt.xlabel('Edad')
plt.ylabel('Cantidad de Clientes')
plt.grid(True)
plt.tight_layout()
plt.show()

# --- GRÁFICO CIRCULAR POR CIUDAD ---
ciudad_counts = df['ciudad'].value_counts()
labels = ciudad_counts.index
sizes = ciudad_counts.values

# Crear etiquetas personalizadas con nombre + cantidad
etiquetas = [f"{ciudad} ({cantidad})" for ciudad, cantidad in zip(labels, sizes)]

plt.figure(figsize=(8, 8))
plt.pie(sizes, labels=etiquetas, autopct='%1.1f%%', startangle=140, colors=plt.cm.Pastel1.colors)
plt.title('Distribución de Clientes según Ciudad')
plt.axis('equal')
plt.tight_layout()
plt.show()

# --- BOX PLOT DE EDAD POR CIUDAD ---
plt.figure(figsize=(10, 6))
sns.boxplot(x='ciudad', y='edad', data=df, palette='pastel')
plt.title('Rango de Edad por Ciudad')
plt.xticks(rotation=45)
plt.tight_layout()
plt.show()
