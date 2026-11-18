# Guía de Ejecución con Docker

Este proyecto cuenta con un entorno Dockerizado completo listo para producción y desarrollo, incluyendo PHP 8.2-FPM, servidor web Nginx, Node.js para compilación de assets, y base de datos MySQL 8.0.

---

## 🚀 Requisitos Previos

- Tener instalado **Docker** y **Docker Compose** (Docker Desktop en Windows o Docker Engine en Linux/WSL).

---

## 🛠️ Inicio Rápido

Para construir las imágenes y levantar todos los contenedores por primera vez, ejecuta en la raíz del proyecto:

```bash
docker compose up -d --build
```

El script de entrada (`docker/entrypoint.sh`) se encarga automáticamente de:
1. Crear el archivo `.env` configurado para los contenedores si no existe.
2. Instalar dependencias de Composer (`vendor`).
3. Generar la clave de aplicación (`APP_KEY`).
4. Esperar a que la base de datos MySQL esté lista y disponible.
5. Ejecutar las migraciones pendientes (`php artisan migrate --force`).
6. Poblar la base de datos inicial con roles y datos de inicio (`php artisan db:seed --force`).
7. Crear el enlace simbólico de almacenamiento (`php artisan storage:link`).
8. Compilar los assets de frontend con Vite (`npm run build`).
9. Ajustar permisos de directorios (`storage` y `bootstrap/cache`).

---

## 🌐 Acceso a los Servicios

### Aplicación Principal
👉 **[http://localhost:8000](http://localhost:8000)**
- **Usuario:** `superadmin`
- **Contraseña:** `admin`

### Administrador de Base de Datos (phpMyAdmin)
👉 **[http://localhost:8080](http://localhost:8080)**
- **Acceso Directo:** Configurado para inicio de sesión automático en la base de datos `ofitic_archivos`.
- **Credenciales manuales (si se requieren):**
  - **Servidor:** `db`
  - **Usuario:** `ofitic_user` | **Contraseña:** `ofitic_password`
  - **Usuario Root:** `root` | **Contraseña:** `root_password`

---

## 📋 Comandos Útiles

### Ver el estado de los contenedores
```bash
docker compose ps
```

### Ver logs en tiempo real
```bash
docker compose logs -f
```
O de un servicio específico:
```bash
docker compose logs -f app
docker compose logs -f db
docker compose logs -f nginx
```

### Detener los contenedores
```bash
docker compose down
```

### Detener y eliminar volúmenes (reinicio limpio de base de datos)
```bash
docker compose down -v
```

### Ejecutar comandos Artisan dentro del contenedor
```bash
docker compose exec app php artisan tinker
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

### Recompilar assets de Tailwind / Vite
```bash
docker compose exec app npm run build
```

---

## 🐳 Estructura de Servicios Docker

| Servicio | Contenedor | Puerto Local | Descripción |
|---|---|---|---|
| **nginx** | `ofitic_nginx` | `8000` | Servidor Web de alta velocidad Nginx |
| **app** | `ofitic_app` | `9000` (interno) | PHP 8.2-FPM con extensiones (`gd`, `pdo_mysql`, `zip`, etc.) + Node.js |
| **db** | `ofitic_db` | `3307` (mapeado a 3306 interno) | Base de datos MySQL 8.0 con volumen persistente `ofitic_mysql_data` |
| **phpmyadmin** | `ofitic_phpmyadmin` | `8080` | Interfaz gráfica web para gestionar la base de datos MySQL |
