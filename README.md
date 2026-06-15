# Manitas Creativas - Proyecto Web

## Requisitos
- Docker Desktop
- Git

## Instalación
1. Clonar el repositorio
2. Copiar `.env.example` como `.env` y configurar credenciales
3. Correr: `docker compose up --build`
4. Abrir: http://localhost:8080

## Credenciales Admin (desarrollo local)
- URL: http://localhost:8080/login.php
- Correo: admin@manitas.com
- Contraseña: admin123

## Estructura
- `public/` - Archivos públicos (index, login, admin)
- `src/config/` - Configuración BD y migraciones
- `src/controllers/` - Controladores
- `src/models/` - Modelos
- `src/views/layouts/` - Vistas
