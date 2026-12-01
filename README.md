
# Proyecto DWES - Login Logoff Tema 5

## Descripción del proyecto

Desarrollo de una aplicación web con control de acceso e identificación de usuarios mediante un formulario de inicio de sesión y una base de datos.

El objetivo principal es estudiar el funcionamiento y la seguridad de las sesiones en PHP, el uso de cookies y el comportamiento de las variables superglobales.

Se diferencia entre una parte pública y una parte privada, a la que únicamente pueden acceder los usuarios que se hayan identificado correctamente.

## Funcionalidades

- Identificación y autenticación de usuarios.
- Validación de los datos introducidos en el formulario.
- Conexión con la base de datos mediante PDO.
- Creación, mantenimiento y destrucción de sesiones.
- Control de acceso a las páginas privadas.
- Registro del número de conexiones de cada usuario.
- Registro de la fecha de conexión actual y anterior.
- Selección de idioma mediante cookies (español y portugués).
- Estudio de las variables superglobales.
- Consulta de la configuración de PHP mediante `phpinfo()`.

## Estructura de directorios

```text
YRMDWESLoginLogoffTema5/
│
├── codigoPHP/
│   ├── login.php
│   ├── inicioPrivado.php
│   └── detalle.php
│
├── config/
│   └── configDB00.php
│
├── core/
│   └── 231018libreriaValidacion.php
│
├── scriptDB/
│   ├── BorraDBYRMDWESLoginLogoffTema5.sql
│   ├── CargaInicialDBYRMDWESLoginLogoffTema5.sql
│   └── CreaDBYRMDWESLoginLogoffTema5.sql
│
├── webroot/
│   ├── css/
│   └── images/
│
├── indexProyectoLoginLogoffTema5.php
└── README.md
```

## Organización de la aplicación

| Archivo o directorio | Descripción |
|---|---|
| `indexProyectoLoginLogoffTema5.php` | Inicio público y selección del idioma. |
| `login.php` | Validación e identificación del usuario. |
| `inicioPrivado.php` | Bienvenida, datos de conexión y cierre de sesión. |
| `detalle.php` | Estudio de las variables superglobales y configuración de PHP. |
| `config/` | Configuración de la conexión a la base de datos. |
| `core/` | Librería de validación de formularios. |
| `scriptDB/` | Scripts de creación, carga inicial y borrado de la base de datos. |
| `webroot/` | Hojas de estilo y recursos gráficos de la aplicación. |

## Gestión y seguridad de las sesiones

Se trabaja sobre el ciclo de vida de las sesiones, desde su inicialización hasta su destrucción, prestando especial atención a la seguridad y al control de acceso.

Se estudia cómo almacenar y recuperar los datos de un usuario durante una sesión, la relación entre las cookies y las sesiones, y la configuración de PHP relacionada con ellas.

También se utiliza una cookie para conservar el idioma seleccionado durante 30 días, incluso después de cerrar la sesión.

El proyecto tiene una finalidad académica, por lo que algunas funcionalidades de estudio requieren medidas adicionales de seguridad en un entorno real de producción.

## Tecnologías y herramientas utilizadas

- PHP, HTML5 y CSS3.
- SQL y MariaDB.
- PDO.
- Apache y Ubuntu Server.
- NetBeans IDE.
- Git y GitHub.

## Autora

**Yolanda Rodríguez Moreno**

- Desarrollo de Aplicaciones Web.
- Desarrollo Web en Entorno Servidor (DWES).
- Unidad de Trabajo 5.

---

© 2026-2027 Yolanda Rodríguez.
