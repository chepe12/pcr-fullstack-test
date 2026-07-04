# API PCR Full Stack 

API REST desarrollada en Laravel 12 como solución para la prueba técnica de Programador Full Stack.

# Tecnologías utilizadas

- PHP 8.2
- Laravel 12
- Laravel Sanctum
- MySQL
- Eloquent ORM
- REST API
- Postman

# Arquitectura

El proyecto fue desarrollado siguiendo el patrón MVC de Laravel y aplicando separación de responsabilidades mediante una capa de servicios.

Que seria algo así:
Controlador -> Servicio -> Modelo -> Base de Datos


Además se implementaron :

- Form Request para validaciones.
- Services para la lógica de negocio.
- Traits para respuestas JSON estandarizadas.
- Laravel Sanctum para autenticación mediante tokens.


# Funcionalidades de la API

## Autenticación

- Login
- Logout
- Usuario autenticado (/me)


## Catálogo de Clientes

- Listar clientes
- Crear cliente
- Actualizar cliente
- Eliminar cliente


## Catálogo de Prioridades

- Listar prioridades
- Crear prioridad
- Actualizar prioridad
- Eliminar prioridad


## Catálogo de Estados

- Listar estados
- Crear estado
- Actualizar estado
- Eliminar estado


## Solicitudes

- Listar solicitudes
- Crear solicitud
- Ver detalle
- Actualizar solicitud
- Eliminar solicitud

Incluye:

- Relaciones con Cliente
- Relaciones con Prioridad
- Relaciones con Estado
- Paginación
- Búsqueda
- Filtros


# Instalación

## Clonar proyecto

```bash
git clone <repositorio>
```

Entrar al proyecto

```bash
cd pcr-fullstack-test
```

Instalar dependencias

```bash
composer install
```

Copiar el archivo de entorno

```bash
copy .env.example .env

Generar la llave

```bash
php artisan key:generate
```

---

# Configuración de Base de Datos

Configurar el archivo `.env`.

Ejemplo:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pcr_fullstack
DB_USERNAME=root
DB_PASSWORD=
```

---

# Ejecutar migraciones

```bash
php artisan migrate
```

# Ejecutar servidor

```bash
php artisan serve
```

La API estará disponible en


http://127.0.0.1:8000

# Autenticación

La API utiliza Laravel Sanctum.

Primero obtener un token mediante:

```
POST /api/v1/login
```

Ejemplo

```json
{
    "email": "admin@pcr.com",
    "password": "password"
}


Luego enviar el token en todas las peticiones protegidas.


Authorization: Bearer {token}


# Endpoints

## Auth

| Método                        | Endpoint |
------------------------------------------------
Método POST colocar en ruta     /api/v1/login 
Método POST colocar en ruta     /api/v1/logout 
Método GET  colocar en ruta     /api/v1/me 


## Clientes

| Método                        | Endpoint |
---------------------------------------------------
Método GET colocar en ruta      /api/v1/clientes 
Método POST colocar en ruta     /api/v1/clientes 
Método GET colocar en ruta      /api/v1/clientes/{id} 
Método PUT colocar en ruta      /api/v1/clientes/{id} 
Método DELETE colocar en ruta   /api/v1/clientes/{id} 

## Prioridades

| Método                        | Endpoint |
--------------------------------------------------
Método GET colocar en ruta      /api/v1/prioridades 
Método POST colocar en ruta     /api/v1/prioridades 
Método GET colocar en ruta      /api/v1/prioridades/{id} 
Método PUT colocar en ruta      /api/v1/prioridades/{id} 
Método DELETE colocar en ruta   /api/v1/prioridades/{id} 


## Estados

| Método                        | Endpoint |
--------------------------------------------------
Método GET colocar en ruta      /api/v1/estados 
Método POST colocar en ruta     /api/v1/estados 
Método GET colocar en ruta      /api/v1/estados/{id} 
Método PUT colocar en ruta      /api/v1/estados/{id} 
Método DELETE colocar en ruta   /api/v1/estados/{id} 



## Solicitudes

| Método | Endpoint |
------------------------------------------------------------
Método GET colocar en ruta      /api/v1/solicitudes
Método POST colocar en ruta     /api/v1/solicitudes 
Método GET colocar en ruta      /api/v1/solicitudes/{id} 
Método PUT colocar en ruta      /api/v1/solicitudes/{id} 
Método DELETE colocar en ruta   /api/v1/solicitudes/{id} 


# Filtros disponibles

Obtener solicitudes por estado 
GET /api/v1/solicitudes?estado_id=1


Obtener solicitudes por prioridad
GET /api/v1/solicitudes?prioridad_id=2

Obtener solicitudes por cliente
GET /api/v1/solicitudes?cliente_id=1

Buscar solicitudes
GET /api/v1/solicitudes?search=reporte

Cambiar cantidad de registros por página
GET /api/v1/solicitudes?per_page=5

```
# Respuesta de la API

Todas las respuestas siguen una estructura uniforme.

```json
{
    "success": true,
    "message": "Operación realizada correctamente.",
    "data": {}
}
```

# Preguntas complementarias

## 1. ¿Qué decisiones tomó para estructurar la solución?

Para el desarrollo de la solución se utilizó Laravel 12 siguiendo el patrón MVC y aplicando una separación de responsabilidades mediante una capa de servicios (Services). Esta decisión permitió mantener los controladores ligeros y centralizar la lógica de negocio, facilitando el mantenimiento y la escalabilidad del proyecto.

Además, se implementaron las siguientes decisiones:

- Laravel Sanctum para la autenticación mediante tokens.
- Form Request para centralizar las validaciones de entrada.
- Trait reutilizable para estandarizar las respuestas JSON de la API.
- Catálogos independientes para Clientes, Prioridades y Estados, evitando valores fijos dentro del código y permitiendo una administración más flexible.
- Relaciones Eloquent entre las entidades para simplificar las consultas y  mantener la integridad de la información.


## 2. ¿Qué validaciones implementó y por qué?

Se implementaron validaciones utilizando Form Request para mantener los controladores limpios y reutilizar la lógica de validación.

Entre las principales validaciones se encuentran:

- Campos obligatorios (`required`) para garantizar que la información mínima sea enviada.
- Longitud máxima (`max`) para evitar datos inconsistentes.
- Validación de tipo (`string`, `integer`, `email`).
- Validación de existencia (`exists`) para asegurar que los identificadores de clientes, prioridades y estados correspondan a registros existentes en la base de datos.


## 3. ¿Qué mejoras aplicaría si tuviera más tiempo?

Si dispusiera de más tiempo implementaría las siguientes mejoras:

- API Resources para controlar y estandarizar las respuestas de la API.
- Pruebas automatizadas (Feature Tests y Unit Tests).
- Documentación interactiva mediante Swagger/OpenAPI.
- Registro de auditoría para almacenar quién crea, modifica o elimina registros.
- Implementación de Roles y Permisos utilizando Policies o Gates.
- Optimización de consultas y uso de caché para catálogos de poca variación.


## 4. ¿Cómo protegería esta funcionalidad si fuera parte de una plataforma corporativa real?

Además de la autenticación implementada mediante Laravel Sanctum, aplicaría las siguientes medidas de seguridad:

- Control de acceso basado en Roles y Permisos.
- Uso de Policies para controlar las acciones permitidas sobre cada recurso.
- Comunicación segura mediante HTTPS.
- Rate Limiting para limitar el número de solicitudes por usuario.
- Registro de auditoría para operaciones críticas.
- Validaciones de autorización sobre cada recurso antes de modificarlo.
- Protección de credenciales utilizando variables de entorno.
- Monitoreo de errores y eventos mediante herramientas de observabilidad.


## 5. ¿Cómo manejaría el versionamiento y despliegue de esta funcionalidad en producción?

Utilizaría Git como sistema de control de versiones, trabajando mediante ramas para el desarrollo de nuevas funcionalidades y posteriormente integrándolas a la rama principal mediante Pull Requests y revisión de código.

El flujo de despliegue sería el siguiente:

- Desarrollo en entorno local.
- Integración y pruebas en ambiente de QA.
- Ejecución de migraciones y validaciones.
- Despliegue controlado al ambiente de producción.
- Monitoreo posterior al despliegue para verificar el correcto funcionamiento.


# Autor

Ing. José Daniel Lazo Arias, M.S.c
Ingeniero en Sistemas y Redes Informaticas