# ISAIA — Información de Salud Mental Analizada con IA

Plataforma web institucional del Centro de Investigación en Ciencias de Información Geoespacial, subsede Yucatán, para la consulta de indicadores agregados de salud mental poblacional.

Presenta el panorama de cada grupo encuestado, la matriz de riesgos críticos y el reporte narrativo generado por el motor de análisis, y permite exportarlo en PDF. **No muestra datos individuales de ninguna persona encuestada**: todo lo que se ve en pantalla son frecuencias y porcentajes de grupo.

Esta es la capa de presentación del sistema. El cálculo de los indicadores y la redacción del reporte los realiza el microservicio [ISAIA API](https://github.com/DiegoMont2002/SIAVIDASAM-api), al que esta aplicación consulta por HTTP.

El sistema recibió inicialmente el nombre SIAVIDASAM, que se conserva en la dirección del repositorio.

---

## Qué muestra

**Panorama poblacional.** Muestra total evaluada, casos que requieren atención prioritaria y casos de riesgo suicida inminente.

**Distribución por severidad.** Dos gráficas de anillo con los niveles del GAD-7 y del PHQ-9, con el recuento y el porcentaje de cada banda.

**Matriz de riesgos críticos.** Los cinco niveles del ASQ y los grados de consumo del ASSIST por sustancia, cada uno con el número de casos, su peso en la muestra y la acción sugerida.

**Reporte narrativo.** Interpretación redactada por el motor de análisis, con un apartado de sugerencias de acción.

**Filtros.** Grupo poblacional, bimestre y año. El selector de año se alimenta de los años que el microservicio reporta con registros, de modo que no ofrece periodos vacíos.

Los resultados se guardan en caché durante treinta minutos. El botón «Regenerar análisis» fuerza una consulta nueva.

---

## Requisitos

* **PHP** 8.4.1 o superior y **Composer**. El `composer.json` declara `^8.3`, pero las versiones fijadas en `composer.lock` (Symfony 8.1) exigen 8.4.1: por debajo de esa versión `composer install` se niega a instalar
* **Node.js** 18 o superior y **npm**
* **MySQL**, para las cuentas de acceso, las sesiones y la caché
* El microservicio **ISAIA API** en ejecución y accesible

---

## Instalación

Clona el repositorio y entra en la carpeta:

```bash
git clone https://github.com/DiegoMont2002/SIAVIDASAM-web.git
cd SIAVIDASAM-web
```

Instala las dependencias:

```bash
composer install && npm install
```

Prepara el archivo de configuración y genera la clave de la aplicación:

```bash
cp .env.example .env && php artisan key:generate
```

Completa en `.env` la conexión a la base de datos y los datos del microservicio:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=centrogeo_db
DB_USERNAME=
DB_PASSWORD=

FASTAPI_URL="http://127.0.0.1:8001"
FASTAPI_KEY=
```

`FASTAPI_KEY` debe coincidir exactamente con la `ISAIA_API_KEY` del microservicio; es la clave compartida entre ambos. El archivo `.env` está excluido del control de versiones y no debe subirse nunca.

Crea las tablas:

```bash
php artisan migrate
```

Si el servidor no da acceso a consola, el repositorio incluye el esquema completo en `database/schema/esquema-web.sql`, listo para importar desde phpMyAdmin.

### Crear la primera cuenta

**El registro público está desactivado**, porque el acceso se limita a personal autorizado. Las cuentas se crean desde la consola:

```bash
php artisan tinker
```

```php
App\Models\User::create([
    'name' => 'Nombre de la persona',
    'email' => 'correo@institucion.mx',
    'password' => Illuminate\Support\Facades\Hash::make('una-contraseña-larga'),
]);
```

Conviene tenerlo presente: al no haber registro ni correo saliente configurado por omisión, la recuperación de contraseña no funciona hasta que se configure un servidor SMTP. Si se pierde una contraseña, se restablece desde la consola.

---

## Ejecución en desarrollo

Hacen falta tres procesos, cada uno en su terminal.

El microservicio, desde la carpeta de la API:

```bash
uvicorn main:app --reload --port 8001
```

El servidor web, desde esta carpeta:

```bash
php artisan serve
```

El compilador de estilos, también desde esta carpeta:

```bash
npm run dev
```

Con los tres activos, el sistema queda en `http://127.0.0.1:8000`.

---

## Despliegue en producción

La aplicación está pensada para un hospedaje compartido, sin consola de administración ni posibilidad de ejecutar procesos persistentes. De ahí tres decisiones que conviene conocer antes de subir nada.

**Los recursos compilados se versionan.** El directorio `public/build` forma parte del repositorio, porque el servidor no dispone de Node para compilarlos. Siempre que se modifique una hoja de estilos o se use una clase de Tailwind que no estuviera antes, hay que recompilar y volver a subir el directorio **completo**:

```bash
npm run build
```

Si se sube el manifiesto sin el paquete al que apunta, la aplicación se sirve sin formato.

**El microservicio vive aparte.** Al no poder ejecutar Python de forma persistente, el motor de análisis se despliega en una plataforma externa y `FASTAPI_URL` apunta a su dirección pública. Su única defensa es la clave compartida, de modo que conviene que sea larga y rotarla si alguna vez queda expuesta.

**No dejes rastros del entorno de desarrollo.** El archivo `public/hot`, que genera `npm run dev`, redirige los recursos a un servidor local inexistente en producción. Está excluido del control de versiones, pero si se sube por FTP por error, el tablero aparecerá sin estilos.

Antes de publicar, en `.env`:

```
APP_ENV=production
APP_DEBUG=false
```

Con `APP_DEBUG=true`, cualquier error muestra en pantalla la traza completa, las rutas del servidor y fragmentos de configuración.

Y en el servidor, para acelerar el arranque:

```bash
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Conviene recordar que, una vez cacheada la configuración, las llamadas a `env()` fuera de los archivos de `config/` devuelven nulo. Por eso los valores del microservicio se leen con `config('services.isaia.url')` y `config('services.isaia.key')`.

---

### Si el sistema vive en una subcarpeta

Cuando la aplicación no ocupa la raíz del dominio sino una subcarpeta —por ejemplo `https://dominio.mx/ISAIA`—, hacen falta tres ajustes que no son evidentes y que dan errores difíciles de interpretar si se omiten.

El proyecto se coloca **fuera** del directorio público del dominio, y dentro de la subcarpeta se deja únicamente el contenido de `public`. Así el `.env` queda fuera del alcance del navegador. Las rutas de `index.php` se corrigen para apuntar a la nueva ubicación del proyecto, y se añade una línea que le indica a Laravel cuál es su directorio público real:

```php
$app->usePublicPath(__DIR__);
```

Sin esa línea, `@vite` busca el manifiesto en la carpeta `public` original, que quedó vacía, y la aplicación responde con un error 500 cuyo mensaje solo aparece en `storage/logs/laravel.log`.

El `.htaccess` de la subcarpeta necesita además `RewriteBase /SUBCARPETA/`. Sin ella, las rutas internas se resuelven contra la raíz del dominio y acaban en el sitio que ocupe ese espacio.

Si el dominio sirve una versión de PHP anterior a la requerida y no conviene cambiarla para todo el sitio —porque lo comparten otras aplicaciones—, en hospedajes con CloudLinux se puede fijar una versión distinta solo para esa carpeta:

```apache
AddHandler application/x-httpd-alt-php84___lsphp .php
```

---

## Estructura

| Ruta | Contenido |
|---|---|
| `app/Http/Controllers/ReporteController.php` | Consulta al microservicio, caché y preparación de los datos del tablero |
| `resources/views/dashboard.blade.php` | El tablero completo, incluidas las gráficas y la hoja de impresión |
| `lang/es/` | Mensajes de autenticación y validación en español |
| `database/schema/esquema-web.sql` | Esquema de las tablas, para importar sin consola |
| `public/build/` | Estilos y scripts compilados, versionados a propósito |

---

## Tecnologías

Laravel 13 · PHP 8.4 · Blade · Tailwind CSS 3 · Vite 8 · Alpine.js 3 · Chart.js 4 · MySQL

---

## Licencia y uso

Desarrollado como proyecto de residencia profesional en CentroGeo, subsede Yucatán. El sistema presenta información de salud mental de carácter poblacional; su uso está sujeto a las disposiciones de la institución y los análisis que ofrece son orientativos, sin sustituir el juicio clínico profesional.
