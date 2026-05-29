# Veterinaria Express

Aplicación web para gestionar el registro de mascotas de una clínica veterinaria, desarrollada con **Laravel 13** y **PostgreSQL**.
Implementa un CRUD completo sobre el recurso Mascota con su relación a Especie.

Proyecto desarrollado como **Examen Segundo Parcial** de la materia INF560 — Desarrollo Web Backend
Carrera de Ingeniería Informática — Gestión 2026.

---

## Requisitos previos

- PHP 8.3 o superior
- Composer
- PostgreSQL 14 o superior

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/Remmy002/veterinaria-app.git
cd veterinaria-app
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar la base de datos

Abre `.env` y ajusta las credenciales:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=veterinaria_app
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña
```

Crea la base de datos en PostgreSQL:

```sql
CREATE DATABASE veterinaria_app;
```

### 5. Ejecutar migraciones y datos de prueba

```bash
php artisan migrate --seed
```

Esto crea las tablas `especies` y `mascotas` e inserta 5 especies y 20 mascotas de prueba.

### 6. Iniciar el servidor

```bash
php artisan serve
```

Abre el navegador en: [http://localhost:8000](http://localhost:8000)