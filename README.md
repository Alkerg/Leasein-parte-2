# Formulario de contacto

Formulario web con nombre, email (opcional) y mensaje. El frontend valida los campos y los envía a una API en PHP, que vuelve a validarlos y los guarda en MySQL.

## Tecnologías

- **Frontend:** HTML, CSS y JavaScript, servido con Nginx
- **Backend:** PHP 8.3 (servidor integrado) con PDO
- **Base de datos:** MySQL 8.4
- **Contenedores:** Docker y Docker Compose

## Depliegue en producción

- **Frontend**: https://frontend-production-c14b4756.up.railway.app
- **Backed**: https://backend-production-6e08ef59.up.railway.app

## Despliegue local con Docker

**Requisito:** tener instalado [Docker Desktop](https://www.docker.com/products/docker-desktop/), o Docker con Docker Compose.

1. Clona el repositorio y entra en la carpeta:

   ```bash
   git clone https://github.com/Alkerg/Leasein-parte-2.git
   cd Leasein-parte-2
   ```

2. Levanta los servicios:

   ```bash
   docker compose up --build
   ```

3. Abre el formulario en **http://localhost:8080**.

| Servicio | URL                                  |
|----------|--------------------------------------|
| Frontend | http://localhost:8080                |
| API      | http://localhost:8000/api/contacto   |
| MySQL    | Solo accesible desde los contenedores |

La tabla `Contactos` se crea automáticamente la primera vez, con [backend/database/init.sql](backend/database/init.sql).

### Consultar la base de datos

Con los servicios levantados, puedes ver los contactos guardados ejecutando una consulta dentro del contenedor de MySQL:

```bash
docker compose exec db mysql -umaster -pmaster leasein_parte_2 -e "SELECT * FROM Contactos ORDER BY fecha_envio DESC;"
```

O bien abre una sesión interactiva de MySQL y escribe tus propias consultas:

```bash
docker compose exec db mysql -umaster -pmaster leasein_parte_2
```

```sql
SELECT id, nombre, email, mensaje, fecha_envio FROM Contactos;
exit
```

Para detener los servicios:

```bash
docker compose down      # detiene los contenedores y conserva los datos
docker compose down -v   # además borra la base de datos
```

## Estructura

```
backend/    API PHP (router.php, server.php, connection.php) y script SQL
frontend/   Formulario (index.html, styles.css, script.js) y configuración de Nginx
docker-compose.yml
```
