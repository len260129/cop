import tkinter as tk
from tkinter import ttk  # Aunque no está explícitamente en la imagen, es buena práctica

# --- Configuración de la Ventana ---
ventana = tk.Tk()
ventana.title("Saludo personalizado")
ventana.geometry("300x200")

# --- Función para el Saludo ---
def saludar():
    # Obtiene el texto de la caja de entrada
    nombre = entrada.get()
    # Actualiza la etiqueta para mostrar el saludo
    # Usando una f-string (f"Hola, {nombre}!") como se ve en la imagen
    etiqueta.config(text=f"¡Hola, {nombre}!")

# --- Elementos de la Interfaz ---

# 1. Instrucción (Etiqueta de texto)
instruccion = tk.Label(ventana, text="Escribe tu nombre:")
instruccion.pack(pady=5)

# 2. Caja de Entrada de Texto (Entry)
entrada = tk.Entry(ventana)
entrada.pack(pady=5)

# 3. Botón para ejecutar la función 'saludar'
boton = tk.Button(ventana, text="Saludar", command=saludar)
boton.pack(pady=10)

# 4. Etiqueta donde aparecerá el saludo
# Se inicializa con texto vacío
etiqueta = tk.Label(ventana, text="")
etiqueta.pack()

# --- Bucle Principal ---
ventana.mainloop()