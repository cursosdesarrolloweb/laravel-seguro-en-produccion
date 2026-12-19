# Laravel seguro en producción

Proyecto final del curso Laravel seguro en producción de [CursosDesarrolloWeb.es](https://www.cursosdesarrolloweb.es). Es una aplicación Laravel 12 con Livewire que lista suscriptores, con la configuración de seguridad de operación que se construye en el curso: workflows de GitHub Actions, Dependabot, la configuración del servidor y el plan para un aviso grave. Tiene un commit por lección.

## Arrancarlo

Necesitas Docker.

```bash
cp .env.example .env
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install --ignore-platform-reqs
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
```

La aplicación está en `http://localhost`. Para ejecutar los tests:

```bash
./vendor/bin/sail artisan test
```

## Auditar las dependencias

El `composer.lock` es el del punto de partida del curso, con avisos de seguridad reales:

```bash
./vendor/bin/sail composer audit --locked
```
