# Servicio Web Contenerizado en AWS

Aplicación web CRUD con notificación por correo electrónico desarrollada en **PHP 8.2 (Apache)** y **MariaDB 10.11**, orquestada con Docker Compose y desplegada en **Amazon EC2**.

**URL Pública Activa:** http://3.137.175.104:8080/
**Autor:** Sergio Alberto Alamilla de Dios — Ingeniería en Sistemas Computacionales (7° "B"), Instituto Tecnológico Superior de Comalcalco.

## Estructura del Proyecto

- `Dockerfile` — Imagen base de la aplicación web
- `docker-compose.yml` — Orquestación de contenedores y volumen persistente
- `.env.example` — Plantilla de variables de entorno
- `.gitignore` — Exclusión de archivos sensibles (`.env`, `*.pem`, `*.sql`)
- `README.md` — Documentación del proyecto
- `src/` — Código fuente de la aplicación

## Despliegue

```bash
git clone [https://github.com/hagsonmillerteng-cyberpractica-docker-aws.git](https://github.com/hagsonmillerteng-cyber/practica-docker-aws.git)
cd practica-docker-aws 
cp .env.example .env
nano .env
sudo docker compose up -d --build
sudo docker ps
