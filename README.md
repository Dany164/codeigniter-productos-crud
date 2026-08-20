# CRUD de Clientes — CodeIgniter 3

Aplicación web desarrollada con **CodeIgniter 3** como ejercicio de familiarización con el framework para el proyecto integrador **"Oficina del Agua"**.

El proyecto utiliza como punto de partida un CRUD de productos proporcionado como ejemplo y posteriormente se desarrolló desde cero un CRUD completo para una entidad diferente: **clientes**.

El CRUD de clientes permite realizar las operaciones de:

* Crear clientes.
* Listar clientes.
* Editar clientes.
* Eliminar clientes.
* Validar los datos enviados mediante formularios.
* Proteger los formularios mediante CSRF.

La aplicación utiliza **MariaDB** como sistema gestor de base de datos.

---

## 1. Nombre del proyecto

**CRUD de Clientes — CodeIgniter 3**

La aplicación corresponde a una prueba de concepto para el proyecto integrador **Oficina del Agua**, cuyo objetivo es practicar el desarrollo de operaciones CRUD utilizando CodeIgniter 3 antes de iniciar el desarrollo principal del proyecto.

La entidad seleccionada para este ejercicio fue **clientes**.

---

## 2. Stack utilizado

### Framework

* **CodeIgniter 3**

### Lenguaje

* **PHP 8.5**

### Base de datos

* **MariaDB 12.3.2**
* Puerto utilizado: `3306`

### Dependencias

* **Composer**
* `codeigniter/framework`
* `vlucas/phpdotenv`

### Frontend

* HTML5
* PHP nativo para las vistas
* Bootstrap 5 mediante CDN

### Herramientas utilizadas

* Visual Studio Code
* Git
* GitHub
* PowerShell
* MariaDB Client

---

## 3. Requisitos

Para ejecutar el proyecto se necesita:

* PHP 8.1 o superior.
* PHP 8.5 recomendado para este proyecto.
* Composer.
* MariaDB instalado y ejecutándose.
* Git, si se desea clonar el repositorio.
* Navegador web.

### Verificar PHP

```bash
php --version
```

### Verificar Composer

```bash
composer --version
```

### Verificar MariaDB

```bash
mariadb --version
```

En este proyecto se utilizó:

```text
MariaDB 12.3.2
```

El servidor de MariaDB utiliza el puerto:

```text
3306
```

---

## 4. Instalación

Si el proyecto fue obtenido desde GitHub, primero se debe clonar el repositorio:

```bash
git clone <URL_DEL_REPOSITORIO>
```

Ingresar a la carpeta del proyecto:

```bash
cd codeigniter-productos-crud
```

Instalar las dependencias mediante Composer:

```bash
composer install
```

Este comando instala las dependencias definidas en `composer.json`, incluyendo el framework CodeIgniter y `vlucas/phpdotenv`.

---

## 5. Configuración de variables de entorno

El proyecto fue configurado para utilizar un archivo `.env` en la raíz.

Esto permite mantener separada la configuración de la base de datos del código de la aplicación.

Crear el archivo `.env` a partir de `.env.example`:

```bash
cp .env.example .env
```

En Windows PowerShell también puede utilizarse:

```powershell
Copy-Item .env.example .env
```

El archivo `.env` debe contener la configuración correspondiente a MariaDB:

```env
DB_HOSTNAME=localhost
DB_USERNAME=root
DB_PASSWORD=TU_CONTRASEÑA
DB_DATABASE=productos_crud
```

Si el usuario `root` no tiene contraseña configurada, el valor puede dejarse vacío:

```env
DB_PASSWORD=
```

La configuración de la conexión se encuentra en:

```text
application/config/database.php
```

Este archivo obtiene los valores mediante `getenv()`.

La carga de las variables de entorno se realiza mediante `vlucas/phpdotenv` desde `index.php`.

> El archivo `.env` no debe subirse al repositorio, ya que puede contener credenciales de acceso a la base de datos. El archivo `.env.example` sirve como plantilla.

---

## 6. Base de datos

La aplicación utiliza **MariaDB 12.3.2** y el puerto `3306`.

La base de datos utilizada es:

```text
productos_crud
```

Aunque el nombre original de la base de datos corresponde al CRUD de productos proporcionado como ejemplo, se reutilizó para mantener la estructura del ejercicio.

### Crear la base de datos

Desde el cliente de MariaDB:

```sql
CREATE DATABASE IF NOT EXISTS productos_crud;
```

Seleccionar la base de datos:

```sql
USE productos_crud;
```

---

## 7. Tabla `clientes`

La tabla utilizada para el ejercicio práctico es `clientes`.

Su estructura es:

```sql
CREATE TABLE IF NOT EXISTS clientes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    direccion VARCHAR(200) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
);
```

El script se encuentra en:

```text
database/schema_clientes.sql
```

Para ejecutarlo desde MariaDB se puede utilizar:

```bash
mariadb -u root -p productos_crud < database/schema_clientes.sql
```

También puede ejecutarse directamente desde el cliente de MariaDB.

Para verificar la tabla:

```sql
USE productos_crud;
SHOW TABLES;
```

Y:

```sql
DESCRIBE clientes;
```

---

## 8. CRUD implementado

El ejercicio solicitado consistía en construir un CRUD completo para una entidad diferente de `productos`.

La entidad seleccionada fue:

```text
clientes
```

### Operaciones implementadas

| Operación | Descripción                            |
| --------- | -------------------------------------- |
| Crear     | Registra un nuevo cliente              |
| Listar    | Muestra todos los clientes registrados |
| Editar    | Permite modificar un cliente existente |
| Eliminar  | Elimina un cliente registrado          |

Todas las operaciones utilizan MariaDB como fuente real de datos.

No se utilizan arrays en memoria ni datos almacenados directamente en el código.

---

## 9. Modelo

El modelo se encuentra en:

```text
application/models/Cliente_model.php
```

El modelo utiliza **Query Builder de CodeIgniter 3** para trabajar con la base de datos.

Implementa las operaciones principales:

```text
obtener_todos()
obtener()
crear()
actualizar()
eliminar()
```

Estas operaciones utilizan los métodos de Query Builder:

```text
get()
insert()
update()
delete()
```

Esto permite separar la lógica relacionada con la base de datos del controlador.

---

## 10. Controlador

El controlador se encuentra en:

```text
application/controllers/Clientes.php
```

Implementa las acciones principales:

```text
index()
crear()
editar()
eliminar()
```

El controlador se encarga de:

* Recibir las peticiones.
* Cargar el modelo.
* Ejecutar las operaciones correspondientes.
* Validar los datos.
* Enviar información a las vistas.
* Redirigir al usuario después de completar una operación.

---

## 11. Vistas

Las vistas del CRUD de clientes se encuentran en:

```text
application/views/clientes/
```

La estructura es:

```text
clientes/
├── index.php
├── crear.php
└── editar.php
```

### `index.php`

Muestra el listado de clientes y proporciona las acciones para editar o eliminar registros.

### `crear.php`

Contiene el formulario para registrar nuevos clientes.

### `editar.php`

Contiene el formulario para modificar los datos de un cliente existente.

Las vistas reutilizan los archivos:

```text
application/views/templates/header.php
application/views/templates/footer.php
```

Estos contienen la estructura común de la interfaz y Bootstrap 5.

---

## 12. Validación de formularios

El proyecto utiliza la librería:

```text
form_validation
```

de CodeIgniter 3.

Los campos del cliente cuentan con validaciones para evitar registros incorrectos.

Entre las validaciones utilizadas se encuentran:

* Campo requerido.
* Longitud máxima.
* Formato de correo electrónico.
* Validación de datos enviados desde el formulario.

La validación se realiza en el servidor antes de ejecutar las operaciones sobre la base de datos.

Esto permite evitar que información incorrecta llegue directamente a MariaDB.

---

## 13. Protección CSRF

La protección CSRF se encuentra activada en:

```text
application/config/config.php
```

Mediante:

```php
$config['csrf_protection'] = TRUE;
```

Los formularios utilizan los helpers de CodeIgniter 3, como:

```php
form_open()
```

Esto permite que CodeIgniter incluya automáticamente el token CSRF correspondiente.

La protección CSRF ayuda a evitar que formularios externos realicen peticiones no autorizadas contra la aplicación utilizando la sesión del usuario.

---

## 14. Ordenamiento del listado

El listado de clientes fue configurado para mostrar los registros ordenados por su identificador de manera ascendente.

Por ejemplo:

```text
ID 2
ID 3
ID 4
...
```

Esto se realiza desde el modelo mediante Query Builder.

De esta manera, el orden mostrado por la aplicación coincide con el orden esperado de los registros.

---

## 15. Estructura relevante del proyecto

```text
codeigniter-productos-crud/
│
├── application/
│   ├── controllers/
│   │   ├── Clientes.php
│   │   └── Productos.php
│   │
│   ├── models/
│   │   ├── Cliente_model.php
│   │   └── Producto_model.php
│   │
│   ├── views/
│   │   ├── clientes/
│   │   │   ├── index.php
│   │   │   ├── crear.php
│   │   │   └── editar.php
│   │   │
│   │   ├── productos/
│   │   └── templates/
│   │
│   └── config/
│       ├── config.php
│       ├── database.php
│       └── routes.php
│
├── database/
│   ├── schema.sql
│   └── schema_clientes.sql
│
├── vendor/
├── .env.example
├── composer.json
├── index.php
└── README.md
```

---

## 16. Rutas principales

El controlador de clientes puede accederse mediante:

```text
http://localhost:8080/clientes
```

Crear un cliente:

```text
http://localhost:8080/clientes/crear
```

Editar un cliente:

```text
http://localhost:8080/clientes/editar/{id}
```

Eliminar un cliente:

```text
http://localhost:8080/clientes/eliminar/{id}
```

El controlador `Productos` se mantiene como parte del ejemplo original del proyecto.

La ruta por defecto de la aplicación está configurada en:

```text
application/config/routes.php
```

Actualmente:

```php
$route['default_controller'] = 'productos';
```

---

## 17. Ejecución

Para iniciar el servidor de desarrollo de PHP se utiliza:

```bash
php -S localhost:8080
```

Luego se puede acceder a:

```text
http://localhost:8080/clientes
```

También se puede acceder a la página principal:

```text
http://localhost:8080/
```

El servidor debe permanecer ejecutándose en la terminal mientras se utiliza la aplicación.

---

# 18. Problemas encontrados y soluciones

Durante la instalación y configuración del proyecto se encontraron varios problemas técnicos.

### 18.1. Redirección de archivos SQL en PowerShell

Inicialmente se intentó ejecutar:

```powershell
mysql -u root -p < database/schema.sql
```

PowerShell no utiliza el operador `<` de la misma forma que Bash para este tipo de redirección.

Se solucionó ejecutando el script directamente desde el cliente de MariaDB.

También se puede utilizar:

```bash
mariadb -u root -p productos_crud < database/schema_clientes.sql
```

desde un entorno que soporte correctamente dicha redirección.

### 18.2. Variables de entorno

La aplicación inicialmente no estaba obteniendo correctamente las variables de `.env` mediante `getenv()`.

Se verificó la instalación de:

```text
vlucas/phpdotenv v5.6.4
```

y se comprobó la carga de las variables utilizando `$_ENV` y `$_SERVER`.

Posteriormente se ajustó la carga de `phpdotenv` para que las variables estuvieran disponibles para la configuración de la base de datos.

### 18.3. Conexión con MariaDB

Se verificó que MariaDB estuviera ejecutándose correctamente y que utilizara el puerto:

```text
3306
```

También se comprobó la conexión utilizando el usuario `root`.

La versión utilizada finalmente fue:

```text
MariaDB 12.3.2
```

### 18.4. Configuración de sesiones

CodeIgniter mostró inicialmente errores relacionados con el almacenamiento de sesiones:

```text
mkdir(): Invalid path
session_start(): Failed to initialize storage module
```

Se corrigió la configuración del directorio de almacenamiento de sesiones para permitir que CodeIgniter pudiera iniciar correctamente las sesiones.

Esto permitió que funcionaran correctamente los mensajes `flashdata` utilizados después de las operaciones CRUD.

### 18.5. Acceso a las rutas

Durante las primeras pruebas se intentó acceder a algunas rutas utilizando un puerto diferente al servidor que estaba ejecutándose.

Finalmente se estableció el uso consistente del servidor de desarrollo:

```text
http://localhost:8080
```

Por ejemplo:

```text
http://localhost:8080/clientes
```

---

# 19. Evidencias de funcionamiento

El ejercicio requiere demostrar las cuatro operaciones principales del CRUD mediante capturas de pantalla.

Las evidencias deben incluir:

### 1. Listar

Listado de clientes obtenidos desde MariaDB.

![Listado de clientes](Imagenes/Listar.png)

### 2. Crear

Formulario y resultado de la creación de un nuevo cliente.

![Creación de cliente](Imagenes/Crear.png)

### 3. Editar

Modificación de un cliente existente y comprobación del cambio.

![Edición de cliente](Imagenes/Editar.png)

### 4. Eliminar

Eliminación de un cliente y comprobación de que ya no aparece en el listado.

![Eliminación de cliente](Imagenes/Eliminar.png)

### Evidencia adicional recomendada

También se recomienda incluir una captura de la validación de formularios al intentar enviar información incompleta o incorrecta.

---

# 20. Reflexión técnica

## 20.1. ¿Qué fue lo que más te costó entender del framework?

Lo que más me costó entender inicialmente fue la relación entre las diferentes partes de la estructura de CodeIgniter 3, especialmente cómo se comunican el controlador, el modelo y las vistas.

Al principio podía identificar cada archivo, pero no tenía completamente claro cuál debía encargarse de cada responsabilidad. Al desarrollar el CRUD de clientes pude comprender mejor que el controlador recibe la petición y coordina el proceso, el modelo se encarga principalmente de trabajar con la base de datos y las vistas muestran la información al usuario.

También fue necesario familiarizarme con algunas características propias de CodeIgniter 3, como los helpers de formularios, Query Builder y `form_validation`.

---

## 20.2. ¿Qué parte de la estructura del proyecto te pareció más importante?

La estructura que me pareció más importante fue la separación entre:

```text
controllers/
models/
views/
```

Esta separación facilita organizar el código y evitar que toda la lógica de la aplicación se encuentre en un solo archivo.

El modelo contiene las operaciones relacionadas con la base de datos, el controlador coordina el flujo de la aplicación y las vistas se encargan de presentar la información.

Considero que esta organización también facilita el mantenimiento y la ampliación del proyecto.

---

## 20.3. ¿Cómo funciona una petición desde que el usuario realiza una acción hasta que obtiene una respuesta?

Cuando el usuario realiza una acción, por ejemplo, presionar el botón **"Nuevo cliente"**, el navegador envía una petición hacia la aplicación.

CodeIgniter recibe la petición y, mediante el sistema de rutas, determina qué controlador y método deben ejecutarse.

Por ejemplo:

```text
/clientes/crear
```

se dirige al controlador:

```text
Clientes
```

y a su método:

```text
crear()
```

El controlador puede cargar el modelo y utilizarlo para consultar o modificar información en MariaDB.

Cuando se trata de un formulario, primero se ejecutan las validaciones correspondientes. Si los datos son válidos, el modelo realiza la operación mediante Query Builder.

Finalmente, el controlador carga una vista o realiza una redirección. El navegador recibe la respuesta y muestra el resultado al usuario.

De forma resumida:

```text
Usuario
   ↓
Petición HTTP
   ↓
Rutas de CodeIgniter
   ↓
Controlador
   ↓
Modelo
   ↓
MariaDB
   ↓
Modelo
   ↓
Controlador
   ↓
Vista / Redirección
   ↓
Respuesta al navegador
```

---

## 20.4. Tres buenas prácticas encontradas

### 1. Separación de responsabilidades

Mantener controladores, modelos y vistas separados permite organizar mejor el código.

Es importante porque facilita encontrar errores y modificar una parte de la aplicación sin afectar innecesariamente las demás.

### 2. Validación de datos en el servidor

Los datos enviados por el usuario no deben considerarse válidos automáticamente.

La utilización de `form_validation` permite comprobar los datos antes de almacenarlos en MariaDB.

Esto ayuda a mantener la integridad de la información.

### 3. Protección contra CSRF

Mantener activada la protección CSRF es importante para evitar peticiones no autorizadas realizadas mediante formularios externos.

En este proyecto se utilizó:

```php
$config['csrf_protection'] = TRUE;
```

junto con los helpers de formularios de CodeIgniter.

### 4. Uso de variables de entorno

La configuración de la base de datos se mantiene en `.env` en lugar de escribir directamente las credenciales dentro del código.

Esto facilita cambiar la configuración entre diferentes entornos y evita almacenar credenciales directamente en el repositorio.

---

## 20.5. Problema técnico y solución

Uno de los problemas técnicos más importantes fue la configuración de la conexión entre CodeIgniter y MariaDB.

La aplicación inicialmente mostraba errores de autenticación porque CodeIgniter no estaba recibiendo correctamente las credenciales desde las variables de entorno.

Para solucionarlo se comprobó la configuración de `phpdotenv`, la existencia del archivo `.env`, las variables `DB_USERNAME` y `DB_DATABASE`, y la configuración de `application/config/database.php`.

Después de corregir la carga de las variables se verificó que CodeIgniter pudiera conectarse correctamente a MariaDB.

También se comprobó directamente la conexión desde el cliente de MariaDB y se confirmó que el servidor utilizaba el puerto `3306`.

---

## 20.6. ¿Qué aprendiste durante esta actividad que será útil para el proyecto del módulo?

Esta actividad me permitió comprender de una manera más práctica cómo trabajar con CodeIgniter 3 y cómo estructurar una aplicación CRUD.

Aprendí a crear modelos utilizando Query Builder, controlar las operaciones mediante controladores, crear vistas reutilizables y utilizar las herramientas de validación y protección CSRF proporcionadas por el framework.

También aprendí a configurar una aplicación para trabajar con variables de entorno y una base de datos MariaDB.

Considero que este conocimiento será útil para el proyecto de **Oficina del Agua**, porque el sistema requerirá varias entidades y operaciones similares. La experiencia adquirida con el CRUD de clientes puede utilizarse como base para desarrollar otros módulos del proyecto de forma más organizada y segura.

---

# 21. Conclusión

El ejercicio permitió poner en práctica el funcionamiento de **CodeIgniter 3** mediante la construcción de un CRUD completo para la entidad `clientes`.

Se logró implementar la conexión con **MariaDB 12.3.2**, operaciones de creación, consulta, actualización y eliminación, validación de formularios, protección CSRF y separación entre modelos, controladores y vistas.

El resultado sirve como una base práctica para continuar con el desarrollo del proyecto integrador **Oficina del Agua**.
