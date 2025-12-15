# Sistema de Gestión de Proyectos

Aplicación web desarrollada con Laravel 12 para la gestión de proyectos mediante operaciones CRUD completas.

## Características

- **CRUD completo de proyectos**: Crear, leer, actualizar y eliminar proyectos
- **Autenticación con JWT**: Sistema de login seguro mediante JSON Web Tokens
- **API REST**: Endpoints para integración con otras aplicaciones
- **Validación de datos**: Validación robusta en formularios y API
- **Interfaz responsiva**: Diseño adaptable con Bootstrap 5
- **Base de datos**: Migraciones y seeders configurados

## Requisitos

- PHP >= 8.2
- Composer
- Node.js y NPM
- Base de datos (MySQL, PostgreSQL, SQLite, etc.)

## Instalación

1. **Clonar el repositorio**
```bash
git clone https://github.com/JeanGuitard04/ipss_ev2_dsw.git
cd ipss_ev2_dsw
```

2. **Instalar dependencias**
```bash
composer install
npm install
```

3. **Configurar el entorno**
```bash
copy .env.example .env
php artisan key:generate
```

4. **Configurar base de datos**

Editar el archivo `.env` con los datos de tu base de datos:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_base_datos
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

5. **Ejecutar migraciones y seeders**
```bash
php artisan migrate:fresh --seed
```

6. **Compilar assets**
```bash
npm run build
```

7. **Iniciar servidor de desarrollo**
```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

## Uso

### Credenciales de acceso

- **Email**: admin@test.com
- **Contraseña**: 123456

### Rutas principales

- `/login` - Inicio de sesión
- `/proyectos` - Listado de proyectos (requiere autenticación)
- `/proyectos/create` - Crear nuevo proyecto
- `/proyectos/{id}` - Ver detalles de un proyecto
- `/proyectos/{id}/edit` - Editar un proyecto

### API Endpoints

Todas las rutas API están bajo el prefijo `/api`:

- `GET /api/proyectos` - Listar todos los proyectos
- `GET /api/proyectos/{id}` - Obtener un proyecto específico
- `POST /api/proyectos` - Crear un nuevo proyecto
- `PUT /api/proyectos/{id}` - Actualizar un proyecto
- `DELETE /api/proyectos/{id}` - Eliminar un proyecto

## Estructura del Proyecto

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ProyectoController.php   # Controlador de proyectos
│   │   └── AuthWebController.php    # Controlador de autenticación
│   └── Middleware/
│       └── JwtMiddleware.php         # Middleware JWT
├── Models/
│   ├── Proyecto.php                  # Modelo de proyecto
│   └── User.php                      # Modelo de usuario
database/
├── migrations/                        # Migraciones de base de datos
└── seeders/                          # Seeders con datos de prueba
resources/
├── views/
│   ├── proyectos/                    # Vistas de proyectos
│   ├── auth/                         # Vistas de autenticación
│   └── layouts/                      # Plantillas base
routes/
├── web.php                           # Rutas web
└── api.php                           # Rutas API
```

## Tecnologías utilizadas

- **Laravel 12**: Framework PHP
- **Bootstrap 5**: Framework CSS
- **Firebase JWT**: Autenticación con JSON Web Tokens
- **MySQL**: Base de datos
- **Blade**: Motor de plantillas

## Licencia

Este proyecto es de código abierto bajo la licencia MIT.

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
