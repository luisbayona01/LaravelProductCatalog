# Laravel Product Catalog 🚀

Catálogo de productos profesional desarrollado con **Laravel 11**, autenticación **JWT (JSON Web Tokens)** e integración con APIs externas. Este sistema permite gestionar categorías, productos y sus imágenes de manera segura y eficiente.

---

### 🌐 Demo en Vivo
Puedes probar la aplicación en funcionamiento y realizar las validaciones online en el siguiente enlace:
[**https://catalogoslaravel.devsoftai.com**](https://catalogoslaravel.devsoftai.com)

---

## 1. Documentación Requerida

Para ejecutar este proyecto, asegúrate de tener instalado lo siguiente en tu entorno de desarrollo:

- **PHP**: ^8.2
- **Composer**: Administrador de dependencias de PHP.
- **Node.js & npm**: Para la compilación de assets con Vite.
- **Base de Datos**: MySQL 8.0+, MariaDB o SQLite.
- **Extensiones PHP**: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`.

---

## 2. Instalación del Proyecto

Sigue estos pasos para poner en marcha el proyecto localmente:

### Paso 1: Clonar el repositorio
```bash
git clone https://github.com/luisbayona01/LaravelProductCatalog.git
cd LaravelProductCatalog
```

### Paso 2: Instalar dependencias de PHP
```bash
composer install
```

### Paso 3: Instalar dependencias de Frontend
```bash
npm install
```

### Paso 4: Configurar el archivo de entorno
```bash
cp .env.example .env
```

### Paso 5: Generar claves de seguridad
```bash
php artisan key:generate
php artisan jwt:secret
```

---

## 3. Configuración

Edita el archivo `.env` configurando los siguientes parámetros esenciales:

| Variable | Descripción | Valor Ejemplo |
|----------|-------------|---------------|
| `APP_NAME` | Nombre de la aplicación | `Laravel Product Catalog` |
| `APP_URL` | URL base del servidor | `http://localhost:8000` |
| `DB_CONNECTION` | Driver de base de datos | `mysql` |
| `DB_DATABASE` | Nombre de la base de datos | `laravel_catalog` |
| `JWT_SECRET` | Clave secreta para JWT | (Generada en el paso anterior) |
| `JWT_TTL` | Tiempo de vida del token (min) | `60` |

---

## 4. Base de Datos

El sistema utiliza migraciones y seeders para estructurar y poblar la información inicial.

### Ejecutar Migraciones
Crea la estructura de tablas necesaria:
```bash
php artisan migrate
```

### Poblar Datos (Seeders)
Carga datos de prueba (categorías y usuarios):
```bash
php artisan db:seed
```

### Resetear Base de Datos (Opcional)
Si necesitas limpiar y volver a migrar todo:
```bash
php artisan migrate:fresh --seed
```

---

## 5. Endpoints de la API

Todas las rutas de la API están prefijadas con `/api`. La mayoría requieren autenticación mediante un **Bearer Token**.

### 🔐 Autenticación
| Método | Ruta | Descripción | Parámetros (JSON) |
|--------|------|-------------|-------------------|
| `POST` | `/register` | Registro de nuevo usuario | `name`, `email`, `password`, `password_confirmation` |
| `POST` | `/login` | Inicio de sesión / Obtener Token | `email`, `password` |
| `GET` | `/me` | Obtener datos del usuario actual | (Requiere Auth) |
| `POST` | `/logout` | Cerrar sesión (Invalidar token) | (Requiere Auth) |
| `POST` | `/refresh` | Refrescar el token actual | (Requiere Auth) |

### 📁 Categorías
| Método | Ruta | Descripción |
|--------|------|-------------|
| `GET` | `/categories` | Listado paginado de categorías |
| `POST` | `/categories` | Crear nueva categoría (`name`, `description`, `status`) |
| `GET` | `/categories/{id}` | Ver detalle de una categoría |
| `PUT` | `/categories/{id}` | Actualizar categoría existente |
| `DELETE` | `/categories/{id}` | Eliminación lógica de categoría |

### 📦 Productos
| Método | Ruta | Descripción |
|--------|------|-------------|
| `GET` | `/products` | Listado paginado con categorías e imágenes |
| `POST` | `/products` | Crear producto (`name`, `price`, `stock`, `category_id`, `status`, `images[]`) |
| `GET` | `/products/{id}` | Ver detalle del producto |
| `PUT` | `/products/{id}` | Actualizar datos del producto |
| `DELETE` | `/products/{id}` | Eliminar producto |

### 📺 Integración Externa (TVMaze)
| Método | Ruta | Descripción |
|--------|------|-------------|
| `GET` | `/external/shows` | Lista series desde TVMaze API (paginado manual) |
| `POST` | `/external/shows/save` | Importa las primeras 10 series como productos locales |

---

## 6. Ejecución del Proyecto

### Servidor de Desarrollo
Para iniciar el servidor de Laravel:
```bash
php artisan serve
```

### Compilación de Assets (Vite)
En una terminal aparte, ejecuta para cargar el frontend:
```bash
npm run dev
```

### Realizar Pruebas
Puedes ejecutar la suite de tests automatizados:
```bash
php artisan test
```

---

## 🖥️ Micro-Frontend de Pruebas

Este proyecto incluye un **Micro-Frontend** integrado desarrollado con Blade y JavaScript nativo para facilitar la prueba de los endpoints de manera visual.

- **Acceso**: Una vez iniciado el servidor (`php artisan serve`), puedes acceder desde tu navegador a `http://localhost:8000`.
- **Funcionalidades**:
  - Registro e Inicio de sesión (Autenticación JWT).
  - Listado dinámico de productos.
  - Creación y actualización de productos con carga de múltiples imágenes.
  - Visualización de estados y categorías en tiempo real.

Este frontend consume directamente los servicios de la API, sirviendo como una implementación de referencia y herramienta de pruebas rápida.

---

