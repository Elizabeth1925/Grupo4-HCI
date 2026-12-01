# Usability Test Dashboard & Asistente IA — Grupo 4 HCI

Aplicación web desarrollada en **Laravel 8 + Blade + Bootstrap 5 + Chart.js + MySQL** para la asignatura **Interacción Humano-Computador (FISEI — Universidad Técnica de Ambato)**.

---

## ¿Para qué sirve este proyecto?

Tradicionalmente las pruebas de usabilidad se registran en hojas de cálculo dispersas, lo que dificulta medir errores, comparar versiones (*Antes vs. Después*) y convertir las observaciones en tareas técnicas SCRUM.

Esta plataforma **centraliza todo el ciclo de una prueba de usabilidad** en un solo sistema:
1. **Planificación:** creas el plan de prueba, defines las tareas con el guion que leerá el moderador y registras a los participantes.
2. **Ejecución:** ejecutas sesiones por participante/tarea/aplicativo, capturas métricas reales (éxito, eficacia 0–3, eficiencia 1–4, satisfacción 1–5, tiempo en segundos y número de errores) y consolidas los hallazgos detectados.
3. **Analítica visual:** el panel principal compara automáticamente el rendimiento entre aplicativos en **4 gráficos interactivos** y una **matriz Participante × Tarea**.
4. **Asistente IA de Sprint Backlog:** lee tus planes, tareas y hallazgos de la base de datos y genera un **Sprint Backlog SCRUM** priorizado (con historias de usuario, Story Points y síntesis estratégica), editable por humanos, con historial de versiones y exportación a **Markdown (`.md`)**, **PDF imprimible** y **Monday.com**.

```mermaid
flowchart LR
    A[1. Catálogos<br/>Aplicativos y Escalas] --> B[2. Plan de Prueba<br/>Tareas + Participantes]
    B --> C[3. Sesiones<br/>Participante × Tarea × App]
    C --> D[4. Observaciones<br/>Métricas y Notas]
    D --> E[5. Hallazgos<br/>Severidad y Prioridad]
    E --> F[6. Panel Analítico<br/>Gráficos Chart.js]
    E --> G[7. Asistente IA<br/>Sprint Backlog MD / PDF]
```

---

## Cómo correr el proyecto en 5 minutos (XAMPP en Windows)

### Requisitos previos
- **XAMPP** con **PHP 8.0.x** y **MySQL**
- **Composer** instalado
- **Git**

### Paso a paso
1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/Elizabeth1925/Grupo4-HCI.git
   cd Grupo4-HCI
   ```
2. **Instalar dependencias de Laravel:**
   ```bash
   composer install
   ```
3. **Crear el archivo `.env` y generar la clave de aplicación:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   *(En Git Bash/Linux/Mac usa `cp .env.example .env`. El archivo `.env.example` ya viene preconfigurado con `DB_DATABASE=grupo4_hci` y usuario `root` sin contraseña para XAMPP).*
4. **Crear la base de datos en MySQL:**
   - Abre el panel de control de **XAMPP** e inicia **Apache** y **MySQL**.
   - Entra a [http://localhost/phpmyadmin](http://localhost/phpmyadmin) y crea una base de datos vacía llamada **`grupo4_hci`**.
5. **Ejecutar migraciones y cargar catálogos + usuarios de prueba:**
   ```bash
   php artisan migrate --seed
   ```
6. **Cargar datos de demostración (recomendado para ver los gráficos y la matriz con datos reales):**
   ```bash
   php artisan db:seed --class=DemoUsabilidadSeeder
   ```
7. **Levantar el servidor local:**
   ```bash
   php artisan serve
   ```
8. Abre en tu navegador: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

### Usuarios de prueba creados por el seeder
| Rol | Correo | Contraseña | Permisos |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@uta.edu.ec` | `password` | Acceso total + módulo `/admin/usuarios` |
| **Evaluador UX** | `evaluador@uta.edu.ec` | `password` | Planificación, Ejecución, Catálogos, Panel y Asistente IA |

> **Nota sobre API Keys opcionales (`.env`):**
> - `GEMINI_API_KEY`: si la dejas vacía, el Asistente IA **sigue funcionando completamente** usando el motor analítico local con los datos reales de tu base de datos MySQL. Si agregas tu clave de Google AI Studio, consultará directamente a Google Gemini.
> - `MONDAY_API_TOKEN` y `MONDAY_BOARD_ID`: opcionales para publicar los ítems del backlog en un tablero de Monday.com.

---

## Guía rápida de módulos y rutas

| Módulo | Ruta | Qué permite hacer |
| :--- | :--- | :--- |
| **Panel Analítico** | `/home` | KPIs en vivo, filtro global por plan, 4 gráficos Chart.js y matriz Participante × Tarea. |
| **Pruebas de Usabilidad** | `/pruebas` | Crear planes de prueba, cambiar estado rápido y ver todo el ciclo unificado del plan. |
| **Tareas y Guiones** | `/tareas` | Definir escenarios, métricas, criterios de éxito y guiones para el moderador (`T1`, `T2`...). |
| **Participantes** | `/participantes` | Registrar sujetos evaluados (`P1`, `P2`...), perfil, experiencia y edad por plan. |
| **Sesiones** | `/sesiones` | Vincular Participante + Tarea + Aplicativo (carga dinámica por plan) y pasar directo a observación. |
| **Observaciones** | `/observaciones` | Registrar éxito, eficacia, eficiencia, satisfacción, tiempo, errores y promover a hallazgo en 1 clic. |
| **Hallazgos** | `/hallazgos` | Consolidar problemas, filtrar por severidad/prioridad/estado y actualizar estado inline. |
| **Catálogos** | `/catalogos` | Administrar Aplicativos (con URL), Métodos, Estados, Severidades y Prioridades. |
| **Asistente IA** | `/ai-assistant` | Generar Sprint Backlog desde BD, editar en Markdown, guardar historial, exportar `.md`/PDF y análisis rápido. |
| **Administración** *(solo admin)* | `/admin/usuarios` | Crear/editar usuarios, cambiar roles (`admin` / `evaluator`) y controlar accesos. |

---

## Mapa del código (dónde hacer cambios)

Si quieres ajustar o mejorar alguna parte del proyecto, estas son las carpetas clave:

- **Rutas web:** `routes/web.php`
- **Controladores (lógica de negocio y validaciones):** `app/Http/Controllers/`
  - `HomeController.php` → Panel analítico y datos de Chart.js
  - `CatalogoController.php`, `PruebaUsabilidadController.php`, `TareaController.php`, `ParticipanteController.php` → Sprint 3
  - `SesionController.php`, `ObservacionController.php`, `HallazgoController.php` → Sprint 4
  - `AiController.php` y `Admin/UserManagementController.php` → Sprint 5
- **Servicios externos (IA y Monday):** `app/Services/GeminiService.php` y `app/Services/MondayService.php`
- **Modelos y relaciones Eloquent:** `app/Models/` (14 modelos incluyendo `User`)
- **Middleware de roles:** `app/Http/Middleware/EnsureUserIsAdmin.php`
- **Vistas Blade y estilos:** `resources/views/`
  - Layout, barra de navegación y paleta institucional (`#193566` / `#2B5A96`): `resources/views/layouts/app.blade.php`
  - Vistas por módulo: `pruebas/`, `tareas/`, `participantes/`, `sesiones/`, `observaciones/`, `hallazgos/`, `catalogos/`, `ai/`, `admin/usuarios/`, `auth/`, `errors/`
- **Migraciones y Seeders:** `database/migrations/` y `database/seeders/`
- **Pruebas automatizadas:** `tests/Feature/`

---

## Cómo colaborar sin romper `main` (Guía para el equipo)

Lee la guía completa en [CONTRIBUTING.md](CONTRIBUTING.md). En resumen:
1. **`main`** contiene siempre la versión estable y funcional del proyecto. **No subas cambios directos a `main`.**
2. Crea tu rama propia a partir de `develop` (o `main`):
   ```bash
   git checkout develop
   git pull origin develop
   git checkout -b feature/mi-mejora
   ```
3. Realiza tus cambios y verifica que todas las pruebas sigan pasando antes de subir:
   ```bash
   php artisan test
   ```
4. Sube tu rama y abre un **Pull Request** en GitHub hacia `develop`:
   ```bash
   git add .
   git commit -m "feat: descripción clara del cambio"
   git push -u origin feature/mi-mejora
   ```

---

## Pruebas automatizadas y solución de problemas

### Ejecutar pruebas (PHPUnit)
Las pruebas usan SQLite en memoria (no borran tus datos de MySQL):
```bash
php artisan test
```

### Problemas frecuentes en local
- **Error de conexión a MySQL (`SQLSTATE[HY000] [2002]`):** verifica que **MySQL** esté iniciado en XAMPP y que exista la base `grupo4_hci` en phpMyAdmin.
- **No se ven cambios en vistas o rutas:** ejecuta `php artisan view:clear && php artisan route:clear && php artisan config:clear`.
- **Error `No application encryption key has been specified`:** ejecuta `php artisan key:generate`.

---

## Resumen de los 6 Sprints y Equipo

| Sprint | Alcance | Estado |
| :--- | :--- | :---: |
| **Sprint 1** | Inicialización Laravel 8, MySQL, GitHub y layout base | Completado |
| **Sprint 2** | Autenticación en español, roles y migración en `users` | Completado |
| **Sprint 3** | Migraciones, modelos, seeders, Catálogos, Pruebas, Tareas y Participantes (HU11–HU15) | Completado |
| **Sprint 4** | Sesiones, Observaciones, Hallazgos, cambios de estado y filtros (HU16–HU20) | Completado |
| **Sprint 5** | Panel Analítico Chart.js, Administración de Usuarios/Roles y Asistente IA conectado a BD (HU21–HU26) | Completado |
| **Sprint 6** | Pulido UX/responsive/WCAG, seeder demo comparativo, pruebas E2E y documentación final (HU27–HU32) | Completado |

**Equipo Grupo 4 — HCI (UTA FISEI):** Elizabeth De la Cruz (`Elizabeth1925`), Verónica Jaque (`ArteMisa82`), Andrew Lara (`alara05`) y Sebastian Vaca (`Sebas2h`).
