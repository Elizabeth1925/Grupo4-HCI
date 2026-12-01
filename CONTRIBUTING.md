# Guía de Colaboración — Grupo 4 HCI

Este documento explica cómo trabajar de forma segura en equipo dentro del repositorio `Elizabeth1925/Grupo4-HCI`.

## Estrategia de ramas
- **`main`**: versión estable y lista para evaluación/entrega. No hacer commits directos aquí.
- **`develop`**: rama de integración donde se prueban los cambios del equipo antes de pasarlos a `main`.
- **`feature/<nombre-corto>`** o **`fix/<nombre-corto>`**: ramas individuales para cada mejora o corrección (ej. `feature/ajustes-ui-veronica`, `fix/validacion-sesiones`).
- **`feature/sprint-3` .. `feature/sprint-6`**: ramas históricas con el registro del desarrollo por sprint.

## Pasos para aportar cambios

1. **Actualiza tu copia local:**
   ```bash
   git checkout develop
   git pull origin develop
   ```
2. **Crea tu rama de trabajo:**
   ```bash
   git checkout -b feature/descripcion-corta
   ```
3. **Haz tus cambios y pruébalos en local:**
   - Levanta el servidor con `php artisan serve` y verifica en el navegador.
   - Ejecuta la suite automatizada (usa SQLite en memoria y no altera tu MySQL):
     ```bash
     php artisan test
     ```
4. **Registra tus cambios con commits claros:**
   - Usa prefijos descriptivos: `feat:`, `fix:`, `ui:`, `docs:`, `test:`.
   - **Nunca subas el archivo `.env` ni claves API privadas** (`.env` ya está ignorado en `.gitignore`).
   ```bash
   git status
   git add <archivos>
   git commit -m "ui: mejorar espaciado en tabla de hallazgos"
   ```
5. **Sube tu rama y abre un Pull Request (PR):**
   ```bash
   git push -u origin feature/descripcion-corta
   ```
   En GitHub, crea un **Pull Request** hacia `develop` indicando qué cambiaste y cómo probarlo. Cuando el equipo lo revise y pase las pruebas, se fusiona a `develop` y luego a `main`.
