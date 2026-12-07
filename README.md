# Usoapi — Autenticación OAuth con Google en Laravel

Aplicación web construida con **Laravel 13** que implementa inicio de sesión mediante **Google OAuth 2.0** utilizando `laravel/socialite`.

## Tecnologías

- PHP ^8.3 & Laravel Framework ^13.7
- Laravel Socialite (`laravel/socialite`)
- Vite

## Instalación y configuración

1. Instala las dependencias de PHP y Node.js:

```bash
composer install
npm install
```

2. Copia el archivo de entorno y genera la clave de la aplicación:

```bash
cp .env.example .env
php artisan key:generate
```

3. Configura tus credenciales de Google OAuth en `.env`:

```env
GOOGLE_CLIENT_ID=tu_client_id
GOOGLE_CLIENT_SECRET=tu_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

4. Ejecuta las migraciones y levanta el servidor:

```bash
php artisan migrate
composer run dev
```

## Rutas principales

- `GET /` — Vista principal (`welcome`)
- `GET /auth/google/redirect` — Redirige al usuario a Google para autenticación
- `GET /auth/google/callback` — Callback de respuesta de Google OAuth
