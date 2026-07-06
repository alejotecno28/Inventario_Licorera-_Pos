# POS EMPRESA - FASE 1

## Descripción General

POS Empresa es un sistema de Punto de Venta (POS) desarrollado en PHP utilizando una arquitectura MVC (Modelo - Vista - Controlador).

El proyecto permite:

* Autenticación de usuarios.
* Gestión de productos.
* Gestión de categorías.
* Dashboard con indicadores generales.
* Operaciones CRUD para productos.
* Navegación dinámica mediante AJAX.
* Conexión a base de datos MySQL utilizando PDO.

---

# Historia de Versiones

## Versión 0.1.0 - Inicio del Proyecto

### Características

* Creación de estructura MVC.
* Configuración inicial de conexión MySQL.
* Implementación de autenticación básica.
* Creación de Dashboard.
* Creación de módulo de productos.
* Creación de módulo de categorías.
* Implementación de vistas con Bootstrap.

### Archivos agregados

```text
config/database.php
public/index.php

app/
├── Controllers
├── Models
├── Views
└── Middleware
```

---

## Versión 0.2.0 - Sistema de Login

### Mejoras

* Validación de usuarios mediante base de datos.
* Creación de sesiones PHP.
* Implementación de cierre de sesión.
* Protección de rutas mediante middleware.

### Componentes

* AuthController.php
* User.php
* AuthMiddleware.php
* login.php

---

## Versión 0.3.0 - Gestión de Productos

### Mejoras

* Listado de productos.
* Creación de productos.
* Edición de productos.
* Eliminación de productos.
* Búsqueda por ID.

### Componentes

* ProductController.php
* Product.php
* create.php
* edit.php
* index.php

---

## Versión 0.4.0 - Gestión de Categorías

### Mejoras

* Listado de categorías.
* Creación de categorías.
* Integración con productos.

### Componentes

* CategoriaController.php
* Categoria.php
* categoria/index.php
* categoria/create.php

---

## Versión 0.5.0 - Dashboard

### Mejoras

Panel de indicadores:

* Total de productos.
* Total de clientes.
* Total de proveedores.
* Ventas del día.
* Compras del día.
* Productos con stock bajo.

### Componentes

* DashboardController.php
* dashboard/index.php

---

# Arquitectura del Proyecto

```text
pos_empresa_fase1/

├── app/
│
├── Controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── ProductController.php
│   └── CategoriaController.php
│
├── Models/
│   ├── User.php
│   ├── Product.php
│   └── Categoria.php
│
├── Views/
│   ├── auth/
│   ├── dashboard/
│   ├── categoria/
│   ├── products/
│   └── layouts/
│
├── Middleware/
│   └── AuthMiddleware.php
│
├── config/
│   └── database.php
│
├── public/
│   ├── index.php
│   └── ajax/
│
└── crear_hash.php
```

---

# Carpetas y Funciones

## app/Controllers

Contiene la lógica de negocio.

### AuthController

Responsable de:

* Login
* Logout
* Manejo de sesiones

### ProductController

Responsable de:

* Listar productos
* Crear productos
* Editar productos
* Actualizar productos
* Eliminar productos

### CategoriaController

Responsable de:

* Gestión de categorías

### DashboardController

Responsable de:

* Obtener estadísticas del sistema

---

## app/Models

Contiene acceso a datos.

### Product.php

Modelo para CRUD de productos.

### Categoria.php

Modelo para CRUD de categorías.

### User.php

Modelo para autenticación.

---

## app/Views

Contiene la interfaz gráfica.

### auth

Pantallas de autenticación.

### dashboard

Panel principal.

### categoria

Pantallas de categorías.

### products

Pantallas de productos.

### layouts

Plantillas generales:

* header.php
* sidebar.php
* footer.php

---

## config

### database.php

Responsable de crear la conexión PDO hacia MySQL.

---

## public

Punto de entrada del sistema.

### index.php

Router principal.

### ajax/

Procesos asincrónicos:

* product_store.php
* product_update.php
* product_delete.php
* categoria_store.php
* load_module.php

---

# Documentación de Funciones

## Database::connect()

### Entrada

No recibe parámetros.

### Salida

```php
PDO
```

### Función

Genera una conexión PDO hacia MySQL.

---

## User::findByUsername()

### Entrada

```php
$username
```

### Tipo

```php
string
```

### Salida

```php
array|null
```

### Función

Busca un usuario por nombre de usuario.

---

## Product::all()

### Entrada

Ninguna.

### Salida

```php
array
```

### Función

Obtiene todos los productos.

---

## Product::find()

### Entrada

```php
$id
```

### Tipo

```php
int
```

### Salida

```php
array
```

### Función

Obtiene un producto por ID.

---

## Product::create()

### Entrada

```php
$data
```

### Tipo

```php
array
```

### Campos esperados

```php
[
    'categoria_id',
    'codigo_barras',
    'sku',
    'nombre',
    'descripcion',
    'costo',
    'precio_venta',
    'stock_actual',
    'stock_minimo',
    'unidad_medida',
    'impuesto',
    'estado'
]
```

### Salida

```php
bool
```

### Función

Inserta un nuevo producto.

---

## Product::update()

### Entrada

```php
$data
```

### Tipo

```php
array
```

Debe contener:

```php
id
categoria_id
codigo_barras
sku
nombre
descripcion
costo
precio_venta
stock_actual
stock_minimo
unidad_medida
impuesto
estado
```

### Salida

```php
bool
```

### Función

Actualiza un producto.

---

## Product::delete()

### Entrada

```php
$id
```

### Tipo

```php
int
```

### Salida

```php
bool
```

### Función

Elimina un producto.

---

## Categoria::all()

### Entrada

Ninguna.

### Salida

```php
array
```

### Función

Obtiene todas las categorías.

---

# Librerías Utilizadas

## PHP PDO

Conexión segura a MySQL.

### Activación

```ini
extension=pdo_mysql
```

---

## Bootstrap 4.6

Diseño responsive.

```html
https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css
```

---

## Bootstrap 5.3

Utilizado en login.

```html
https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css
```

---

## jQuery

Carga dinámica de módulos.

```html
https://code.jquery.com/jquery-3.7.1.min.js
```

---

## AdminLTE 3.2

Plantilla administrativa.

```html
https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css
```

```html
https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js
```

---

## Font Awesome

Iconografía.

```html
https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css
```

---

## DataTables

Tablas avanzadas.

```html
https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css
```

---

## Chart.js

Gráficos del Dashboard.

```html
https://cdn.jsdelivr.net/npm/chart.js
```

---

# Requisitos del Sistema

* PHP 8.0+
* Apache 2.4+
* MySQL 8+
* Composer (opcional)
* Navegador moderno

---

# Instalación

## 1. Clonar repositorio

```bash
git clone repositorio.git
```

## 2. Crear base de datos

```sql
CREATE DATABASE pos_empresa;
```

## 3. Configurar conexión

Archivo:

```text
config/database.php
```

Modificar:

```php
private $host='localhost';
private $db='pos_empresa';
private $user='root';
private $pass='';
```

## 4. Iniciar servidor

```bash
php -S localhost:8000 -t public
```

---

# Usuario Inicial

Generar hash:

```bash
php crear_hash.php
```

Contraseña por defecto:

```text
admin123
```

---

# Próximas Mejoras

* CRUD completo de categorías.
* Gestión de clientes.
* Gestión de proveedores.
* Gestión de ventas.
* Gestión de compras.
* Reportes PDF.
* Dashboard con gráficos.
* API REST.
* Control de permisos por rol.
* Auditoría de acciones.
