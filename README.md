# 📚 Prueba Técnica – Sistema de Biblioteca (Laravel + PostgreSQL)

## 🧾 Descripción del Proyecto

Aplicación API REST desarrollada en **Laravel** con base de datos **PostgreSQL**, que gestiona autores, libros, usuarios y préstamos.  
El objetivo es demostrar la capacidad de estructurar relaciones entre entidades, construir endpoints funcionales y aplicar reglas de negocio básicas de inventario y préstamos.

---

## ⚙️ Tecnologías Utilizadas

- **PHP 8+**
- **Laravel 10**
- **Composer**
- **PostgreSQL**
- **pgAdmin / XAMPP**
- **Postman** para pruebas de API

---

## 🧩 Estructura General

### Tablas principales
| Tabla | Descripción |
|-------|--------------|
| `autores` | Información básica del autor |
| `libros` | Datos de los libros y stock disponible |
| `autor_libro` | Relación muchos a muchos entre autores y libros |
| `usuarios` | Registro de usuarios del sistema |
| `prestamos` | Control de préstamos y devoluciones |

---

## 🔗 Relaciones Principales

- **Autor ↔ Libro**: Relación *muchos a muchos* (`autor_libro`)
- **Libro ↔ Préstamo**: Un libro puede tener muchos préstamos (*uno a muchos*)
- **Usuario ↔ Préstamo**: Un usuario puede tener muchos préstamos (*uno a muchos*)

---

## 🚀 Instalación y Ejecución

### 1️⃣ Clonar el proyecto
```bash
git clone <repositorio>
cd <carpeta_proyecto>
