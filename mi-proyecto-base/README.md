# Mi Proyecto Base Web

Starter template genérico para iniciar proyectos web con **HTML5, CSS3, JavaScript ES6+, PHP y Git**. Incluye una interfaz adaptable, componentes PHP reutilizables y un endpoint JSON de demostración.

## 1. Requisitos

- PHP 8.0 o superior (recomendado).
- Navegador web moderno.
- Git.
- Laragon, XAMPP o el servidor integrado de PHP.

## 2. Estructura del proyecto

```text
mi-proyecto-base/
├── index.php
├── README.md
├── .gitignore
├── .env.example
├── assets/
│   ├── css/styles.css
│   ├── js/app.js
│   └── img/.gitkeep
├── config/config.php
├── includes/
│   ├── header.php
│   └── footer.php
└── api/ejemplo.php
```

## 3. Descargar o clonar el repositorio

Si el proyecto ya está publicado en GitHub:

```bash
git clone https://github.com/USUARIO/mi-proyecto-base.git
cd mi-proyecto-base
```

Reemplaza `USUARIO` por tu nombre de usuario u organización de GitHub.

Si descargaste el ZIP, descomprímelo y abre una terminal dentro de la carpeta del proyecto.

## 4. Configurar y ejecutar localmente

### Opción A: servidor integrado de PHP

Desde la carpeta raíz del proyecto, ejecuta:

```bash
php -S localhost:8000
```

Abre en el navegador:

- Aplicación: http://localhost:8000
- Endpoint JSON: http://localhost:8000/api/ejemplo.php

Para detener el servidor, pulsa `Ctrl + C` en la terminal.

### Opción B: Laragon

1. Copia la carpeta `mi-proyecto-base` dentro de `C:\laragon\www\`.
2. Inicia Laragon y pulsa **Iniciar todo**.
3. Abre `http://localhost/mi-proyecto-base/`.

> Si cambias el nombre de la carpeta, actualiza la URL según corresponda.

## 5. Variables de entorno

El archivo `.env.example` documenta las variables que podría necesitar una futura instalación. Cópialo como `.env` cuando incorpores un cargador de variables de entorno:

```bash
cp .env.example .env
```

En Windows PowerShell puedes usar:

```powershell
Copy-Item .env.example .env
```

La plantilla no carga `.env` automáticamente ni depende de paquetes externos. No guardes contraseñas ni claves privadas en el repositorio.

## 6. Personalización

- `config/config.php`: nombre de la aplicación, URL base y zona horaria.
- `includes/header.php`: encabezado y navegación.
- `includes/footer.php`: pie de página y carga de JavaScript.
- `assets/css/styles.css`: colores, tipografía, distribución y responsive.
- `assets/js/app.js`: interacciones del navegador y llamadas Fetch.
- `api/ejemplo.php`: endpoint de ejemplo. Aquí puedes agregar validación y lógica de negocio.

## 7. Publicar en GitHub

Crea primero un repositorio vacío en GitHub. No es necesario inicializarlo con README, licencia o `.gitignore` porque esos archivos ya están en este proyecto.

Desde la carpeta raíz, ejecuta los comandos siguientes y reemplaza la URL remota por la de tu repositorio:

```bash
git init
git add .
git commit -m "Initial commit: proyecto base web"
git branch -M main
git remote add origin https://github.com/USUARIO/mi-proyecto-base.git
git push -u origin main
```

Para los siguientes cambios:

```bash
git add .
git commit -m "Describe el cambio realizado"
git push
```

## 8. Notas de seguridad y buenas prácticas

- Valida y sanitiza en el servidor todos los datos recibidos.
- Usa consultas preparadas cuando conectes una base de datos.
- Protege formularios con tokens CSRF cuando corresponda.
- No expongas errores internos en producción; registra los detalles en logs privados.
- Mantén secretos fuera del control de versiones.
- Usa HTTPS y configura permisos adecuados en el servidor.

## Licencia

Puedes adaptar esta plantilla para proyectos personales, académicos o comerciales. Añade la licencia que corresponda a tu proyecto.
