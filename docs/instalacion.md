# Instalación local en XAMPP

Guía para instalar FLOCK — Agenda Cultural en Windows con Apache, PHP y
MariaDB/MySQL. Los comandos presuponen la ruta estándar `C:\xampp` y clonan
la rama de integración `develop`, una vez integrada la entrega con gestión de
pagos presenciales; se registra el commit instalado para que la prueba sea
reproducible.

## Requisitos

- Windows 10/11.
- Apache 2.4.
- PHP 8.1 o superior, con las extensiones `PDO` y `pdo_mysql`.
- MariaDB 10.4 o superior (o una versión compatible de MySQL).
- Git para clonar el repositorio y un navegador actualizado.
- XAMPP es la opción recomendada porque incluye Apache, PHP, MariaDB y
  phpMyAdmin.

La instalación de referencia del proyecto se ha comprobado con PHP 8.2.12,
Apache 2.4.58 y MariaDB 10.4.32.

## 1. Iniciar XAMPP y clonar el repositorio

1. Instala XAMPP en `C:\xampp` y abre el Panel de Control de XAMPP.
2. Inicia los módulos **Apache** y **MySQL** (XAMPP incluye MariaDB bajo ese
   nombre).
3. Abre PowerShell y clona el repositorio dentro de `htdocs`:

   ```powershell
   Set-Location C:\xampp\htdocs
   git clone --branch develop --single-branch https://github.com/bbaakkuu-svg/EvenHub-Agenda-Cultural.git
   Set-Location .\EvenHub-Agenda-Cultural
   git branch --show-current
   git rev-parse --short HEAD
   ```

La primera orden de verificación debe mostrar `develop`; conserva el hash
devuelto por la segunda junto al registro de la instalación. La estructura
resultante debe incluir `app`, `config`, `database`, `docs` y `public` dentro de
`C:\xampp\htdocs\EvenHub-Agenda-Cultural`.

## 2. Crear e importar la base de datos

El esquema crea la base `flock_db`, las tablas y los datos semilla. En
particular, el script elimina y vuelve a crear las tablas de esa base: úsalo
solo en una instalación nueva o después de hacer una copia de seguridad.

### Opción A: phpMyAdmin

1. Abre <http://localhost/phpmyadmin/>.
2. Selecciona **Importar** en la vista del servidor, sin seleccionar antes una
   base de datos.
3. Elige `C:\xampp\htdocs\EvenHub-Agenda-Cultural\database\schema.sql` y pulsa
   **Continuar**.
4. Comprueba que se ha creado `flock_db` y que contiene las tablas
   `usuarios`, `categorias`, `espacios_municipales`, `eventos` e
   `inscripciones`.

### Opción B: Consola

Desde **Símbolo del sistema (cmd.exe)**, ejecuta el cliente de MySQL incluido
en XAMPP y pasa el esquema por la entrada estándar:

```bat
cd /d C:\xampp\htdocs\EvenHub-Agenda-Cultural
C:\xampp\mysql\bin\mysql.exe --default-character-set=utf8mb4 -u root < database\schema.sql
```

Si el usuario de la base de datos tiene contraseña, añade `-p` al comando; el
cliente la solicitará. Si la importación muestra un error, revisa las
credenciales de MySQL y que el servicio esté iniciado.

### Actualizar una instalación existente

No vuelvas a importar `schema.sql` sobre una base con datos que quieras
conservar: el script elimina y vuelve a crear las tablas. Para añadir el flujo
de reservas con pago presencial, haz primero una copia de seguridad y aplica
una sola vez la migración aditiva a la base configurada en `config/config.php`:

```bat
C:\xampp\mysql\bin\mysql.exe -u root flock_db < database\migrations\20261130_add_cash_payment_holds.sql
```

Este archivo solo se aplica a una base creada con una revisión anterior que no
tenga las columnas de pago. Una instalación nueva debe importar únicamente el
`schema.sql` de la revisión elegida, que ya incluye esos campos. No ejecutes la
migración más de una vez sobre la misma base.

Sustituye `flock_db` por el valor configurado en `DB_NAME`. Si el usuario de
MySQL tiene contraseña, añade `-p` para que el cliente la solicite. En
phpMyAdmin, selecciona la base existente antes de importar el archivo de
migración. Las inscripciones anteriores se conservan confirmadas; su pago se
marca como `no_aplica` porque no es posible deducir retrospectivamente si
fueron pagadas. No ejecutes la migración más de una vez sobre la misma base.

## 3. Configurar la conexión

`config/config.php` contiene la configuración local y no se incluye en el
repositorio. Créalo copiando la plantilla:

```powershell
Copy-Item .\config\config.example.php .\config\config.php
```

Edita `config/config.php` y ajusta estas constantes para que coincidan con tu
instalación:

| Constante | Valor habitual en XAMPP |
|---|---|
| `DB_HOST` | `localhost` |
| `DB_PORT` | `3306` |
| `DB_NAME` | `flock_db` |
| `DB_USER` | `root` en una instalación local nueva |
| `DB_PASS` | Vacío por defecto en XAMPP; usa la contraseña configurada si existe |
| `DB_CHARSET` | `utf8mb4` |
| `APP_URL` | `http://localhost/EvenHub-Agenda-Cultural/public` |
| `APP_DEBUG` | `true` para desarrollo local; `false` para una entrega o entorno público |

No publiques ni subas `config/config.php`: puede contener credenciales locales.
El archivo está excluido del control de versiones.

## 4. Abrir la aplicación

Con Apache y MySQL iniciados, abre:

- Aplicación: <http://localhost/EvenHub-Agenda-Cultural/public/>
- Inicio de sesión de gestión:
  <http://localhost/EvenHub-Agenda-Cultural/public/login.php>
- Panel de gestión (requiere iniciar sesión):
  <http://localhost/EvenHub-Agenda-Cultural/public/admin/index.php>

Si la ruta devuelve un error de conexión, verifica que MySQL esté iniciado,
que `flock_db` exista y que `DB_HOST`, `DB_PORT`, `DB_USER` y `DB_PASS` en
`config/config.php` sean correctos.

## 5. Credenciales locales de prueba

El esquema incluye dos cuentas de demostración:

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `admin123` |
| Gestor cultural | `gestor_cultura` | `cultura2026` |

Son credenciales públicas incluidas únicamente para desarrollo y evaluación
local. Cámbialas antes de cualquier despliegue accesible desde Internet y no
reutilices estas contraseñas en otros servicios.

## Verificación rápida

1. Confirma que la página principal carga en la URL local indicada.
2. Inicia sesión con una de las cuentas de prueba y comprueba que se muestra
   el panel de gestión.
3. Si la aplicación no conecta con la base de datos, revisa los mensajes del
   log de PHP/Apache en `C:\xampp\apache\logs\error.log`.
