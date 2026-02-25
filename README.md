# 🐳 Laravel Docker Template (Personal)

Este repositorio es una plantilla base para el desarrollo de aplicaciones Laravel utilizando Docker. Está diseñado para ser clonado o usado como plantilla de GitHub, permitiendo levantar un entorno de desarrollo profesional en minutos.

## 🛠️ Stack Tecnológico

* **PHP 8.4-fpm** (Extensiones incluidas: Redis, PDO MySQL, MBString, GD, Zip, BCMath).
* **Nginx** (Servidor web optimizado para Laravel).
* **MySQL 8.0** (Base de datos relacional).
* **Redis** (Gestión de Cache, Sesiones y Colas).
* **Node.js 20 & NPM** (Para Vite y compilación de assets).
* **phpMyAdmin** (Interfaz gráfica para la base de datos).

---

## 🚀 Cómo empezar un proyecto nuevo

Si has usado el botón **"Use this template"** en GitHub, sigue estos pasos en tu terminal:

### 1. Clonar el nuevo repositorio
```bash
git clone [https://github.com/tu-usuario/tu-nuevo-proyecto.git](https://github.com/tu-usuario/tu-nuevo-proyecto.git)
cd tu-nuevo-proyecto
```

### 2. Configuración de Base de Datos
Antes de levantar el entorno, personaliza el nombre de tu proyecto y base de datos:
- En .env.example: cambia DB_DATABASE=laravel por el nombre de tu BBDD
- En docker-compose.yml: dentro del servicio db, cambia MYSQL_DATABASE: laravel por el mismo nombre que pusiste en el .env
- En docker-aliases.sh: (Opcional) Actualiza el alias ddb con el nuevo nombre de la base de datos

### 3. Instalación automática
```bash
# Copiar el archivo de entorno
cp .env.example .env

# Levantar contenedores y construir imágenes
docker compose up -d --build

# Instalar dependencias de PHP
docker compose exec app composer install

# Generar clave de seguridad
docker compose exec app php artisan key:generate

# Ejecutar migraciones iniciales
docker compose exec app php artisan migrate

# Instalar y compilar Frontend
docker compose exec app npm install
docker compose exec app npm run dev
```


## 🌐 Puertos y Acceso

| Servicio    | URL / Host            | Credenciales (Default)                        |
|-------------|-----------------------|-----------------------------------------------|
| Laravel App | http://localhost:8000 | -                                             |
| phpMyAdmin  | http://localhost:8080 | Servidor: db, Usuario: laravel, Pass: laravel |
| MySQL       | localhost:3306        | DB: laravel, User: laravel, Pass: laravel     |
| Redis       | redis:6379            | -                                             |

## 🔧 Solución de Problemas
### Error de permisos en Storage/Logs
Si ves un error de "Permission denied" al abrir la web:
```bash
docker compose exec app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
docker compose exec app chmod -R 775 /var/www/storage /var/www/bootstrap/cache
```

### Cambios en la Base de Datos no aplicados
Si cambias el nombre de la base de datos en el docker-compose después de haberlo levantado por primera vez, deberás limpiar los volúmenes:
```bash
docker-compose down -v
docker-compose up -d
```

¡Feliz desarrollo! 🚀

