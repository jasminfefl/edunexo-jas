# EduNexo · Directorio de estudiantes y docentes

Proyecto de las Unidades 3 y 4 (Back-End y publicación de app web) de **Desarrollo de Software Multiplataforma**.

- **Alumno:** Jasmin Felipe Flores
- **Grupo / Matrícula:** ITI-401_25311020002
- **App publicada:** _https://edunexo-jas.infinityfreeapp.com/_
- **Código fuente:** https://github.com/jasminfefl/edunexo-jas

## ¿Qué es y para qué sirve?

EduNexo es una aplicación web hecha en PHP con el patrón **MVC**. Sirve para que estudiantes y docentes se registren, inicien sesión y consulten un directorio de personas, y para que un administrador gestione a todos los usuarios. Lo que cada persona puede ver depende de su nivel de usuario.

## Tecnologías y para qué se usó cada una

| Tecnología | Para qué se usó |
|---|---|
| PHP 8 con PDO | Lógica del servidor y acceso a la base de datos con consultas preparadas |
| MySQL / MariaDB | Guardar los usuarios (base `jaspro_db`, tabla `usuarios`) |
| Apache + `.htaccess` | Reescribir las URLs hacia `index.php` y bloquear carpetas internas |
| Bootstrap 5 | Diseño responsivo (se adapta al celular) |
| jQuery + AJAX | Enviar formularios y cargar la tabla sin recargar la página |
| DataTables | Tabla del directorio con paginación, búsqueda y orden |
| SweetAlert2 | Mensajes y confirmaciones al usuario |

## Usuarios de prueba que se ingresaron

Se cargaron con `db/jaspro.sql` para poder probar cada nivel sin tener que registrar a nadie.

| Nivel | Usuario | Contraseña | Se ingresó para… |
|---|---|---|---|
| **admin** | `0000` | `Admin#2026` | Probar la gestión completa: ver a todos y crear, editar y eliminar usuarios |
| **teacher** | `0042` (Laura Méndez) | `Jaspro#2026` | Probar que un docente ve a otros docentes y a los estudiantes, sin poder modificar nada |
| **teacher** | `0077` (Carlos Ramírez) | `Jaspro#2026` | Tener un segundo docente y comprobar que cada docente ve a los demás |
| **student** | `9692` (Jasmin Felipe) | `Jaspro#2026` | Probar que un estudiante solo consulta a otros estudiantes |
| **student** | `0102` (Mario Pérez) | `Jaspro#2026` | Tener un segundo estudiante en la lista del directorio |

El **usuario** de cada persona son los últimos 4 dígitos de su teléfono. Si otra persona ya los usa, se alargan a 5, 6… dígitos para que nunca se repita.

## Qué se hizo en cada módulo

### Registro (`/register.php`)
- **Campos:** teléfono, correo, nombre, apellido paterno, apellido materno, género, nivel, usuario y contraseña con confirmación.
- **Validación en el navegador** (`register.js`) para avisar al instante, y **otra vez en el servidor** (`Validator.php`) porque la validación del navegador se puede saltar.
- **Contraseña segura:** mínimo 8 caracteres, una mayúscula, un número y un carácter especial. Se guarda con `password_hash()`, nunca en texto plano.
- **Nivel automático:** todo registro público queda como `student`. El campo se muestra deshabilitado y el servidor lo ignora aunque alguien lo cambie. Así nadie puede darse permisos de administrador desde el formulario; solo un admin puede cambiar el nivel de otra persona.

### Inicio de sesión (`/login.php`)
- Se entra con **usuario + contraseña**. Se busca al usuario y se compara la contraseña con `password_verify()`.
- Al entrar se guardan en `$_SESSION` el id, usuario, nombre y nivel, y se regenera el ID de sesión con `session_regenerate_id(true)` para evitar la fijación de sesión.
- Si algo falla siempre se responde **"Credenciales inválidas"**, para no revelar si el usuario existe.

### Control de acceso por niveles
El filtro se aplica en el servidor, no solo ocultando botones.

| Nivel | Qué ve en el directorio | Qué puede hacer |
|---|---|---|
| **student** | Solo estudiantes | Consultar |
| **teacher** | Docentes y estudiantes | Consultar |
| **admin** | Todos | Consultar, crear, editar y eliminar |

Si alguien sin permiso intenta editar o eliminar, el servidor responde `403`. El admin no puede quitarse su propio nivel ni eliminar su propia cuenta.

### Cierre de sesión (`/logout.php`)
Vacía la sesión, borra la cookie, ejecuta `session_destroy()` y redirige al login.

## Estructura del proyecto (MVC)

```
index.php              Punto de entrada
.htaccess              Reescritura de URLs, bloqueo de carpetas internas y HTTPS
controllers/           RouterController, UserController, UsuariosController
models/                UsuarioModel (consultas a la base de datos)
views/                 errors/ · users/ (login y registro) · usuarios/ (directorio)
db/                    config.php, conexion.php y jaspro.sql (base de datos)
utils/                 Auth, Validator, View
resources/             css/ · js/ · img/ · template/ (encabezado, pie y scripts)
```

`login.php`, `register.php` y `logout.php` no son archivos sueltos: el `.htaccess` manda todo a `index.php` y `RouterController` los traduce a `user/auth`, `user/create` y `user/logout`. Es así a propósito para que el proyecto siga el patrón MVC.

## Seguridad aplicada y contra qué protege

| Medida | Protege contra |
|---|---|
| Consultas preparadas con PDO | Inyección SQL |
| Token CSRF en cada formulario que escribe datos | Que otro sitio envíe acciones en nombre del usuario |
| Escape de datos al mostrarlos | XSS (código malicioso en nombres u otros campos) |
| Regenerar el ID de sesión al entrar | Fijación de sesión |
| Cookie de sesión `HttpOnly`, `SameSite` y `Secure` | Robo de la cookie desde JavaScript y envío por HTTP |
| `.htaccess` bloquea `controllers/`, `models/`, `db/`, `utils/`, `views/`, `.md` y `.sql` | Que descarguen el código o la base de datos desde el navegador |
| Redirección forzada a HTTPS (solo en producción) | Que los datos viajen sin cifrar |

## Instalación / Publicación (InfinityFree)
1. Subir todos los archivos al hosting de InfinityFree, sin olvidar `.htaccess` y la carpeta `resources/` (ahí van los `js` del ojito).
2. Crear la base de datos en el panel de InfinityFree e importar `db/jaspro.sql` (crea la base y los usuarios de prueba).
3. Editar `db/config.php` con los datos de conexión que te da InfinityFree (host, usuario, contraseña y nombre de la base de datos).
4. Editar `BASE_URL` con tu dominio real, por ejemplo: `https://tu-dominio.infinityfreeapp.com`.
5. Activar el certificado SSL en el panel de InfinityFree y comprobar que funciona `mod_rewrite`.
6. Abrir tu dominio y probar:
   - Registrarte en `register.php` (tu usuario serán los últimos 4 dígitos de tu celular).
   - La contraseña debe tener mínimo 8 caracteres, una mayúscula, un número y un carácter especial.
   - Ya puedes ver / ocultar la contraseña con el ojito azul en login y registro.
7. Después de subir cambios, abrir la página con `Ctrl + Shift + R` para borrar el caché y que se vean los cambios.

## Instalación local (opcional, solo si lo quieres probar en tu compu con XAMPP)
1. Copiar la carpeta del proyecto dentro de `htdocs/` y encender Apache y MySQL.
2. En phpMyAdmin, importar `db/jaspro.sql`.
3. Revisar `db/config.php` (por defecto usuario `root` sin contraseña).
4. Dejar `BASE_URL` en `http://localhost/NOMBRE_DE_LA_CARPETA`.
5. Abrir `http://localhost/NOMBRE_DE_LA_CARPETA/`.
