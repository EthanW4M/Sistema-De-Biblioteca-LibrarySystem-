## Laboratorio Práctico: I Corte.

* **Estudiante** Kelvin Manaure.
* **C.I:** v-30.572.564
* **Carrera:** Ing. Sistemas.
* **Asignatura:** Lenguaje de Programacion II.
* **Docente:** Ing. Alonzo Centeno.
* **Institución:** Universidad Nacional Experimental Politécnica de la Fuerza Armada Nacional Bolivariana (U.N.E.F.A).
* **Núcleo:** Carabbobo.
* **Extension:** Guacara.
* **Fecha:** 15 de noviembre del 2025.


# Sistema de Gestión de Biblioteca (MVC)

Este es un sistema web básico para la gestión de una pequeña biblioteca, desarrollado en respuesta a un ejercicio practico de programación. El proyecto está construido desde cero en **PHP** puro, implementando la arquitectura **MVC (Modelo-Vista-Controlador)**, y siguiendo el paradigma de **POO (Programación Orientada a Objetos)** con un autoloader mediante **Composer** (PSR-4).

**El sistema es auto-instalable:** 

 Ya que, creará automáticamente la base de datos y la estructura de tablas en el primer arranque si no existen.


## Características Principales

* **Arquitectura MVC:** Separación clara de la lógica (Modelos), la presentación (Vistas) y el control (Controladores).
* **Autenticación:** Sistema completo de **Registro** y **Login** de usuarios, usando `password_hash` para el almacenamiento seguro de contraseñas.
* **Autorización (Roles):**
    * **Admin:** Puede ver y gestionar todos los módulos (CRUD de Libros, Autores y Préstamos).
    * **Member (Miembro):** Solo puede ver la lista de libros y su propio historial de préstamos. No puede ver los enlaces de administración.
* **CRUD de Autores:** (Crear, Leer, Actualizar, Eliminar) - Protegido solo para Admins.
* **CRUD de Libros:** (Crear, Leer, Actualizar, Eliminar) - Protegido solo para Admins.

* **Gestión de Préstamos:**
* **Lógica de Negocio (Stock):** El sistema descuenta el `stock` de un libro al registrar un préstamo y lo restaura al marcarlo como devuelto.
* **Seguridad de BD:** Se utilizan **Transacciones SQL** (`BEGIN TRANSACTION`, `COMMIT`, `ROLLBACK`) para garantizar que el `stock` y el registro del préstamo se realicen de forma atómica.
* **Validación de Stock:** No se pueden prestar libros sin stock disponible.
* **Programación Defensiva:** El sistema maneja errores de integridad de la BD (ej. no se puede eliminar un autor con libros o un libro con préstamos) haciendo uso del `try...catch`.


## Análisis Funcional y Lógica de Negocio

El sistema se diseñó partiendo del análisis de requerimientos para implementar una buena lógica de negocio.

* **Autenticación y Registro:** Se implementó un flujo completo de registro (`/auth/register`) e inicio de sesión (`/auth/login`). La seguridad de las contraseñas se garantiza usando `password_hash()` para el almacenamiento y `password_verify()` para la comprobación.

* **Autorización (Sistema de Roles):** El sistema identifica dos roles:
    * `admin`: Creado por defecto (`admin@library.com`), el cual tiene acceso a todos los módulos CRUD (`AuthorsController`, `BooksController`, `LoansController`) a través del filtro `AdminController`.
    * `member`: Rol por defecto en el registro público. Solo tiene permisos de lectura (`index`) en Libros y Préstamos. La interfaz (Vistas) se adapta para ocultar los botones de administración.

* **Lógica de Préstamos (Stock):** Es la lógica de negocio central. Se implementó usando **Transacciones SQL** (`beginTransaction`, `commit`, `rollBack`) en el modelo `Loan.php` para asegurar la atomicidad.

    1.  Al prestar (`Loan::create`), se comprueba el stock y se resta `1` a la tabla `books`.
    2.  Al devolver (`Loan::returnBook`), se suma `1` al stock.
    3.  El sistema previene préstamos si `stock <= 0` arrojando un `Exception`.

* **Lógica para la Integridad de los Datos (Validación):**
    * **Frontend/Capa 8:** Se usa una clase `Validation` la cual es reutilizable (`app/Core/Validation.php`) para validar el formato de entrada (ej. `email`, `minLength`, `digits`, `password`).
    * **Backend/BD:** Se usa `try...catch` en los controladores para atrapar errores de la BD (ej. `UNIQUE` en ISBN, `FOREIGN KEY` al eliminar) y reportarlos amigablemente al usuario.


El sistema está diseñado para dos flujos de trabajo principales, basados en el rol del usuario (Admin y Member).

### Flujo del Administrador (Admin)

El administrador gestiona todo el inventario y los préstamos de la biblioteca.

1.  **Inicio:** El admin inicia sesión con las credenciales por defecto (`admin@library.com` / `admin1234`).
2.  **Gestión de Autores:** El admin va a la sección "Autores" para añadir, editar o eliminar autores. (El sistema previene eliminar autores si ya tienen libros asignados).
3.  **Gestión de Libros:** El admin va a "Libros" para añadir nuevos libros, seleccionando un autor existente y asignando un `stock` inicial y un `ISBN` (validado).
4.  **Gestión de Préstamos:**
    * **Registrar:** Un usuario (`member`) solicita un libro físicamente. El admin va a "Préstamos", "Registrar Nuevo Préstamo", selecciona el libro (solo aparecen los que tienen stock) y el usuario (`member`) que lo solicita.
    * **Devolución:** Cuando el libro es devuelto, el admin va al listado de "Préstamos" y hace clic en "Marcar Devolución".
5.  **Resultado:** El `stock` del libro se actualiza automáticamente en ambos casos (resta al prestar, suma al devolver).

### Flujo del Miembro (Member)

El miembro (el público general) utiliza el sistema como un portal de consulta.

1.  **Registro:** Un nuevo miembro se registra en el sistema a través del formulario público (`/auth/showRegister`).
2.  **Inicio de Sesión:** El miembro inicia sesión.
3.  **Consulta de Libros:** El miembro puede navegar a la sección "Libros" para ver el catálogo completo y comprobar el `stock` disponible. No verá botones de administración (Añadir, Editar, Eliminar).
4.  **Consulta de Préstamos:** El miembro puede ir a la sección "Préstamos" para ver un historial de **solo sus propios préstamos**, verificando qué libros tiene pendientes (`Pendiente`) y cuáles ya ha devuelto.


## Tecnologías Utilizadas

* **Backend:** PHP 8.0+ (POO)
* **Base de Datos:** MySQL
* **Arquitectura:** MVC
* **Gestor de Dependencias:** Composer (para autoload PSR-4)


## Instalación y Puesta en Marcha

Los pasos para ejecutar el proyecto en un entorno local (como XAMPP) son los siguientes.

**Requisitos Previos:**
* PHP 8.0+
* Servidor web Apache (con `mod_rewrite` activado)
* Servidor MySQL
* Composer

**Pasos:**

1.  **Clonar el repositorio:**
    ```bash
    git clone [https://github.com/](https://github.com/)[EthanW4M]/[LybrarySystem].git
    cd [TU_REPOSITORIO]
    ```

2.  **Instalar dependencias de Composer:**
    ```bash
    composer install
    ```
    *(Esto instalará `phpdotenv` y generará el `vendor/autoload.php`)*.

3.  **Configurar el Entorno:**
    * En la raíz del proyecto, crea un archivo llamado `.env`.
    * Copia y pega el siguiente contenido en el `.env`:

    ```env
    # Configuración de Base de Datos
    DB_HOST=localhost
    DB_PORT=3306
    DB_NAME=libraryBD
    DB_USER=root
    DB_PASS=
    
    # URL de la Aplicación (¡Ajustar si es necesario!)
    # (Esta debe ser la URL a la carpeta raíz del proyecto, NO a /public)
    APP_URL=http://localhost/library-mvc
    ```
    *(**Importante:** Ajustar `DB_USER` y `DB_PASS` si la configuración del MySQL es diferente).*

4.  **Ejecutar la Aplicación:**
    * Asegurar que Apache y MySQL estén corriendo en XAMPP.
    * Abrir el navegador e ir a la URL que apunta a la carpeta `/public` del proyecto.
    * **URL de ejemplo:** `http://localhost/library-mvc/public/`

    **¡Eso es todo!** Al abrir el sistema por primera vez, este creará automáticamente la base de datos `libraryBD` y todas las tablas necesarias.


## Usuario Administrador (Auto-generado)

Por motivos practicos, el sistema creara automáticamente un usuario administrador por defecto para facilitar las pruebas.

* **Email:** `admin@library.com`
* **Contraseña:** `admin1234`

Simplemente usa esas credenciales para iniciar sesión y acceder a todas las funciones de administración.


