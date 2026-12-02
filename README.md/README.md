# 📒 Sistema de Gestión de Contactos

Aplicación web para administrar contactos personales con inicio de sesión y operaciones CRUD.

---

## 🌐 1. URL pública
> danny-contacts.ct.ws/

## 📸 2. Capturas de pantalla
![Pantalla de Inicio de Sesión](capturas/login.png)
*Pantalla de acceso al sistema*

![Panel Principal](capturas/panel.png)
*Panel con lista de contactos y opciones*

![Agregar Contacto](capturas/agregar.png)
*Formulario para registrar un nuevo contacto*

> 💡 **Consejo:** Crea una carpeta llamada `capturas/` en tu proyecto, guarda ahí tus imágenes y pon el nombre del archivo en cada enlace.

## 💻 3. Tecnologías utilizadas
- **Lenguaje:** PHP 7+
- **Base de datos:** MySQL
- **Conexión BD:** PDO
- **Frontend:** HTML5 + CSS3
- **Servidor web:** InfinityFree (alojamiento gratuito)
- **Control de versiones:** Git + GitHub

## 🛠️ 4. Instalación local

### Requisitos previos
- Servidor local como **XAMPP**, WAMP o similar
- PHP versión 7.0 o superior
- MySQL/MariaDB

### Pasos de instalación
1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/tu-usuario/tu-repositorio.git

   2. **Colocar archivos** en la carpeta `htdocs` (si usas XAMPP)
3. **Crear la base de datos** en phpMyAdmin:

```
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    correo VARCHAR(100),
    ciudad VARCHAR(50),
    categoria VARCHAR(50) DEFAULT 'Sin categoría',
    favorito TINYINT(1) DEFAULT 0,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
   - Nombre de la base de datos: `ejemplosdesarrolloweb`
   - Ejecutar el siguiente código SQL para crear las tablas:
4. **Configurar la conexión** — verificar que el archivo `config.php` tenga tus credenciales locales:

```
<?php
$servidor = "localhost";
$usuario = "root";
$contraseña = "";
$base_datos = "ejemplosdesarrolloweb";
$conexion = new PDO("mysql:host=$servidor;dbname=$base_datos;charset=utf8", $usuario, $contraseña);
```
5. **Iniciar el servidor** de Apache y MySQL desde el panel de XAMPP
6. **Acceder desde el navegador** a:

```
http://localhost/ejemplosdesarrolloweb/login.php
```

## ✨ 5. Mejoras respecto a la versión anterior

Tabla

| Mejora | Descripción |
| --- | --- |
| ✅ Conexión con PDO | Cambio de MySQLi a PDO para mayor seguridad y consistencia en el código |
| ✅ Corrección de errores de sintaxis | Resueltos errores con `bind_param` → `bindParam` y nombres de columnas |
| ✅ Creación automática de tablas | Se incluye el código SQL para crear la estructura completa |
| ✅ Mensajes de error amigables | Se agregaron mensajes claros para el usuario |
| ✅ Funcionalidad completa CRUD | Crear, Leer, Editar, Eliminar y marcar como favorito |
| ✅ Protección de rutas | Verificación de sesión activa en cada página privada |
| ✅ Control de versiones con Git | Todo el proyecto respaldado en repositorio remoto |

---

**Autor:** Luis Valente
**Última actualización:** Noviembre 2026

```

---

## 📋 Pasos finales:
1. **Copia** el texto de arriba
2. **Pégalo** en un archivo nuevo llamado `README.md`
3. **Completa** con tu URL, tus capturas y tus detalles
4. **Guárdalo** en la carpeta principal de tu proyecto
5. **Súbelo a Git** con:
   ```bash
   git add README.md
   git commit -m "Agregado archivo README completo"
   git push
```