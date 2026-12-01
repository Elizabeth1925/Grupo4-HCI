# Usability Test Dashboard & Asistente IA — Grupo 4 HCI

Plataforma web desarrollada en **Laravel 8 + Blade + Bootstrap 5 + Chart.js + MySQL** para la asignatura **Interacción Humano-Computador (FISEI — Universidad Técnica de Ambato)**.

Permite planificar pruebas de usabilidad, diseñar tareas con guiones de moderador, registrar participantes, capturar sesiones y observaciones cuantitativas/cualitativas, consolidar hallazgos, analizar métricas comparativas en gráficos interactivos y generar automáticamente el **Sprint Backlog SCRUM** con **Google Gemini** (con motor determinista local de respaldo, historial de versiones, exportación `.md`/PDF y sincronización opcional con Monday.com).

---

## Equipo de Desarrollo (Grupo 4)
- **Elizabeth De la Cruz** (`Elizabeth1925`)
- **Verónica Jaque** (`ArteMisa82`)
- **Andrew Lara** (`alara05`)
- **Sebastian Vaca** (`Sebas2h`)

---

## Módulos Implementados (Sprints 1–6)

| Sprint | Alcance | Entregables Principales |
| :--- | :--- | :--- |
| **Sprint 1** | Inicialización y Estructura | Proyecto Laravel 8, MySQL, repositorio GitHub, layouts base Bootstrap 5. |
| **Sprint 2** | Autenticación y Usuarios | Login y Registro en español (`laravel/ui`), columna `role` (`admin`/`evaluator`) y verificación de roles. |
| **Sprint 3** | Funcionalidades Principales I (HU11–HU15) | 13 migraciones y modelos Eloquent con relaciones, `CatalogoSeeder`, `UserSeeder`, gestión de **Catálogos**, **Pruebas de Usabilidad**, **Tareas** y **Participantes**. |
| **Sprint 4** | Funcionalidades Principales II (HU16–HU20) | CRUD completo de **Sesiones** (con carga AJAX de dependencias), **Observaciones** (métricas ISO 9241 + promoción a hallazgo) y **Hallazgos**, cambios rápidos de estado y filtros combinados. |
| **Sprint 5** | Administración e Integración (HU21–HU26) | Middleware `admin` y CRUD de **Usuarios/Roles** (`/admin/usuarios`), **Panel Analítico Chart.js** (4 gráficas + matriz Participante × Tarea) y **Asistente IA de Sprint Backlog** conectado a BD (`sprint_backlog_history`, `.md`, PDF, Monday.com). |
| **Sprint 6** | Pruebas, Correcciones y Entrega Final (HU27–HU32) | Refinamiento visual/responsive/WCAG 2.1 AA, páginas `403`/`404` en español, `DemoUsabilidadSeeder`, saneamiento XSS, pruebas funcionales E2E y documentación final. |

---

## Requisitos
- **PHP 8.0.x** (XAMPP) con extensiones `pdo_mysql`, `pdo_sqlite`, `mbstring`
- **Composer**
- **MySQL / MariaDB**

## Instalación y Configuración

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/Elizabeth1925/Grupo4-HCI.git
   cd Grupo4-HCI
   ```
2. Instalar dependencias PHP:
   ```bash
   composer install
   ```
3. Copiar `.env.example` a `.env` y generar la clave de aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Iniciar **Apache** y **MySQL** en XAMPP, crear la base de datos vacía `grupo4_hci` en phpMyAdmin y verificar en `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=grupo4_hci
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Opcional para integración externa)*:
   ```env
   GEMINI_API_KEY=tu_clave_de_google_ai_studio
   MONDAY_API_TOKEN=tu_token_monday
   MONDAY_BOARD_ID=id_del_tablero
   ```
   > Si no se configura `GEMINI_API_KEY`, el sistema utiliza automáticamente un **motor analítico determinista local** alimentado por los registros reales de la base de datos.

5. Ejecutar migraciones y seeders base (catálogos + usuarios QA):
   ```bash
   php artisan migrate --seed
   ```
6. *(Opcional — recomendado para demostraciones)* Cargar el estudio comparativo de ejemplo (*Antes vs Después*) para poblar gráficos, matriz y hallazgos:
   ```bash
   php artisan db:seed --class=DemoUsabilidadSeeder
   ```

### Credenciales QA por defecto (contraseña: `password`)
- **Administrador:** `admin@uta.edu.ec` *(acceso total + módulo `/admin/usuarios`)*
- **Evaluador UX:** `evaluador@uta.edu.ec` *(gestión de pruebas, sesiones, observaciones, hallazgos y Asistente IA)*

---

## Ejecución del Proyecto
```bash
php artisan serve
```
Abrir en el navegador: `http://127.0.0.1:8000`

## Pruebas Automatizadas (PHPUnit)
La suite utiliza SQLite en memoria (`phpunit.xml`) y cubre Sprints 3, 4, 5 y 6 (migraciones, seeders, relaciones Eloquent, validaciones, permisos por rol, analítica, IA, exportación y manejo de errores):
```bash
php artisan test
```
