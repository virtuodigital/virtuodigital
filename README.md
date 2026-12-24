- 👋 Hi, I’m @virtuodigital
- 👀 I’m interested in full stack development with PHP, JS, CSS
- 🌱 I’m currently learning life lessons
- 💞️ I’m looking to collaborate on nothing at the moment
- 📫 How to reach me: diego@virtuodigital.com

<!---
virtuodigital/virtuodigital is a ✨ special ✨ repository because its `README.md` (this file) appears on your GitHub profile.
You can click the Preview link to take a look at your changes.
--->

# Páginas familiares

Este repositorio agrega dos páginas en español para el sitio personal:

- `/jesus` — portafolio fotográfico, con panel para subir, ordenar y categorizar imágenes.
- `/joel` — book profesional y experiencia para reclutadores de talento, con panel para fotos, sesiones, experiencia y textos.

La página de inicio publicada del dominio no está en este repositorio. Estas carpetas están pensadas para colocarse junto a ese sitio, sin reemplazar `index` ni `/assets` existentes.

## Requisitos

- PHP 8.1 o superior, con PDO SQLite, GD y Fileinfo
- Apache con PHP, o el servidor integrado de PHP para pruebas locales

## Instalación local

```bash
php bin/setup.php
php -S 127.0.0.1:8080 router.php
```

`bin/setup.php` crea la base, carga las fotos iniciales y define las contraseñas de los paneles. Las fotos de Jesús siguen siendo imágenes de muestra. El book de Joel usa fotos públicas de su portafolio. Si no pasas `JESUS_OWNER_PASSWORD` y `JOEL_OWNER_PASSWORD`, el script genera contraseñas y las muestra una sola vez. No se guardan en el repositorio.

Para definirlas tú:

```bash
JESUS_OWNER_PASSWORD='elige-una-clave' JOEL_OWNER_PASSWORD='elige-otra-clave' php bin/setup.php
```

Luego abre:

- http://127.0.0.1:8080/jesus/
- http://127.0.0.1:8080/jesus/admin/
- http://127.0.0.1:8080/joel/
- http://127.0.0.1:8080/joel/admin/

Para cambiar una contraseña después:

```bash
JESUS_OWNER_PASSWORD='nueva-clave' php bin/setup.php --reset-password=jesus
```

## Dónde se guardan los datos

Por defecto, con el marcador `storage/.use-local`, la base y las cargas quedan en:

- `storage/virtuodigital.sqlite`
- `storage/uploads/jesus/`
- `storage/uploads/joel/`

Esos archivos no se versionan. En un hosting, conviene sacarlos de la raíz pública:

1. Borra `storage/.use-local`.
2. Copia `includes/config.local.php.example` a `includes/config.local.php` y apunta `storage` a una carpeta fuera del document root.
3. O define `VIRTUODIGITAL_STORAGE`.

Las imágenes grandes se reducen a 2000 px en el lado más largo antes de guardarse. También se crea una miniatura.

## Publicar junto al sitio actual

No subas este repositorio encima de la raíz publicada. Copia solo lo necesario:

- `jesus/`
- `joel/`
- `includes/`
- `assets/css/admin.css`
- `db/`
- `bin/setup.php` (ejecútalo por SSH o en local; no lo dejes accesible)
- `storage/` solo si los datos vivirán dentro del sitio, protegidos para que no se puedan descargar

No reemplaces el `index` ni la carpeta `/assets` que ya usa la página de Diego. El `.htaccess` de la raíz de este repositorio no debe sobrescribir el `.htaccess` que ya exista en el servidor.

`/jesus` y `/joel` hoy responden 404 en el sitio público porque esas carpetas todavía no están en el document root. El servidor ya ejecuta PHP: una petición a un `.php` inexistente responde `File not found.`, distinto del 404 de Apache. No hace falta un cambio de rutas si Apache sirve `index.php` dentro de cada carpeta. Sí hace falta poder escribir la base y las imágenes, y confirmar que `includes/` y el almacenamiento no se pueden abrir desde el navegador.

## Pruebas

```bash
php tests/run.php
```
