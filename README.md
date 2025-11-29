# Laravel Tasks App  
Aplicación web para gestionar tareas, desarrollada con Laravel.  
Permite crear, editar, marcar como completadas, eliminar y generar automáticamente un PDF por cada tarea mediante Jobs y Queues.

---

## Características principales

- Crear nuevas tareas  
- Editar tareas existentes  
- Marcar tareas como completadas  
- Eliminar tareas  
- Generación automática de PDFs al crear una tarea  
- Descarga de PDFs desde la vista principal  
- Colas (Queues) funcionando con un Job dedicado  
- Bootstrap 5 para la interfaz  
- Almacenamiento seguro de PDFs en `/storage/app/private/tasks`

---

## Tecnologías utilizadas

- **Laravel 12**
- **PHP 8.2**
- **MySQL / SQLite**
- **Bootstrap 5**
- **Laravel Queues**
- **DomPDF / Snappy PDF**
- **Composer**

---

## Instalación del proyecto

Sigue estos pasos para levantar la aplicación en tu máquina local:

### 1 Clonar el repositorio

```bash
git clone https://github.com/TU_USUARIO/tareas-laravel.git
cd tareas-laravel

2️  Instalar dependencias
composer install

3️ Crear archivo .env
cp .env.example .env

4️ Generar key de Laravel
php artisan key:generate

5️ Configurar la base de datos

Edita .env y asigna tus credenciales MySQL o SQLite.

6️ Ejecutar migraciones
php artisan migrate

7️ Iniciar servidor de desarrollo
php artisan serve

Configurar Queues (Colas)

Los PDFs se generan mediante un Job que se ejecuta en segundo plano.

Para activar el trabajador de colas:

php artisan queue:work


Esto debe estar ejecutándose mientras creas tareas.

Generación y descarga de PDFs

Los PDFs se generan automáticamente cuando se crea una tarea.
La ruta donde se guardan es:

storage/app/private/tasks/{id}.pdf


Luego pueden descargarse desde el listado de tareas (vista index).

Ejecutar tests
php artisan test