# ProviEmplea API - Documentación del Proyecto

API REST desarrollada en Laravel para la plataforma de empleo **ProviEmplea**. El sistema permite gestionar perfiles de talentos (bajo el modelo de currículum ciego), empresas empleadoras y procesos de selección/seguimiento de la OMIL.

---

## Entorno

El proyecto se encuentra completamente contenedorizado para garantizar su portabilidad y despliegue rápido:
* **Backend:** Laravel 11 / PHP 8.x
* **Base de Datos:** MySQL
* **Documentación:** OpenAPI 3.0 & Swagger UI mediante L5-Swagger
* **Orquestación:** Docker & Docker Compose

---

## 📋 Arquitectura de la API (Endpoints Documentados)

La API está estructurada en **4 secciones oficiales** completamente accesibles e interactivas desde la interfaz gráfica:

### 1. 🏥 Health
* `GET /api/health` - Verificar estado y salud del servicio (Observabilidad).

### 2. 👥 Personas (Talentos)
* `GET /api/personas` - Listar talentos activos en formato de CV ciego (sin datos identificables).
* `POST /api/personas` - Registrar una nueva persona/talento (Cálculo automático de completitud y generación de código `PROV-2026-XXXX`).
* `GET /api/personas/{id}` - Obtener el perfil completo de una persona por ID.
* `PUT /api/personas/{id}` - Actualizar los datos de un talento.
* `PATCH /api/personas/{id}/validar` - Validar perfil para su publicación en vitrina (Uso administrativo).
* `DELETE /api/personas/{id}` - Desactivar un perfil de forma lógica.

### 3. 🏢 Empresas
* `GET /api/empresas` - Listar empresas empleadoras validadas y activas.
* `POST /api/empresas` - Registrar una nueva empresa en el sistema.
* `GET /api/empresas/{id}` - Obtener información de una empresa por ID.
* `PUT /api/empresas/{id}` - Actualizar datos de la empresa.
* `PATCH /api/empresas/{id}/validar` - Validar empresa para permitir publicaciones (Uso administrativo).
* `DELETE /api/empresas/{id}` - Desactivar perfil de empresa.

### 4. 💼 Administración
* `GET /api/admin/contactos` - Listar todas las solicitudes de contacto realizadas por las empresas.
* `POST /api/api/admin/contactos` - Registrar una nueva solicitud de contacto entre empresa y talento.
* `PATCH /api/admin/contactos/{id}/estado` - Actualizar el flujo del proceso (pendiente, contactado, entrevista, seleccionado).
* `GET /api/admin/estadisticas` - Panel general de métricas operativas de la plataforma OMIL.


