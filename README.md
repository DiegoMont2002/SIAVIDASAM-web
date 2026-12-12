### `README.md` para la Interfaz Web en Laravel (`ISAIA-web`)

```markdown
# ISAIA — Información de Salud Mental Analizada con IA

Plataforma web institucional desarrollada en **Laravel** y **Tailwind CSS** para la visualización de indicadores de salud mental, matriz de riesgos críticos y generación de reportes ejecutivos en PDF, en colaboración con **CentroGeo**.

## Requisitos previos
* **PHP** 8.2+ y **Composer**
* **Node.js** 18+ y **NPM**
* **MySQL** (para usuarios y sesiones locales)
* **API de ISAIA (Python)** ejecutándose en el puerto `8001`

## Instalación

1. Clona el repositorio e ingresa al proyecto:
   ```bash
   git clone [https://github.com/DiegoMont2002/NOMBRE-DE-TU-REPO-WEB.git]             (https://github.com/DiegoMont2002/NOMBRE-DE-TU-REPO-WEB.git)
   cd NOMBRE-DE-TU-REPO-WEB

2. Instala las dependencias de PHP y Node.js:
    composer install
    npm install

3. Crea el archivo **.env** y genera la clave de la aplicación:
    cp .env.example .env
    php artisan key:generate

4. Cponfigura el archivo **.env** con la conexión a tu base de datos local, correo SMTP y la API de Python:
    APP_NAME="ISAIA"
    APP_ENV=local
    APP_DEBUG=true
    APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)
    
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=centrogeo_db
    DB_USERNAME=root
    DB_PASSWORD=tu_password
    
    FASTAPI_URL="[http://127.0.0.1:8001](http://127.0.0.1:8001)"
    FASTAPI_KEY="tu_clave_secreta_compartida_con_python"

5. Ejecuta las migraciones de la base de datos:
    php artisan migrate

## Cómo iniciar el sistema completo (3 terminales)
Para que **ISAIA** funcione correctamente en entorno local, abre **3 terminales independientes** y ejecuta un comando en cada una:

1. **Terminal 1** - Iniciar el servidorde análisis e IA(en la carpeta de la API Python):
    uvicorn main:app --reload --port 8001

2. **Terminal 2** - Iniciar el servidor web(en la carpeta de Laravel):
    php artisan serve

3. **Terminal 3** - Compilar, cargar los estilos y diseños(rn la carpeta de Laravel):
    npm run dev

Una vez activos los tres procesos, abre tu navegador en http://127.0.0.1:800 para ingresar al sistema
