# 🎫 Sistema de Gestión de Solicitudes de Soporte Técnico

**Proyecto Final — Desarrollo Web con Laravel 11**

**Docente:** Berrios Gomez, Gedion Benjamin  
**Alumno:** Antony Sedan Calderón  
**Fecha:** Diciembre 2026

---

## 📌 Descripción

Plataforma web desarrollada en **Laravel 11** que permite a una institución educativa registrar y gestionar solicitudes de soporte técnico realizadas por estudiantes y docentes. Reemplaza el método tradicional (verbal/mensajes) por un sistema digital con seguimiento, roles diferenciados y panel administrativo.

---

## 🛠️ Tecnologías Utilizadas

| Tecnología | Uso |
|------------|-----|
| **Laravel 11** | Framework PHP con patrón MVC |
| **MySQL 8** | Base de datos relacional |
| **Laravel Breeze** | Sistema de autenticación (login, registro, logout) |
| **Tailwind CSS** | Framework de estilos para la interfaz |
| **Vite** | Compilador de assets (CSS/JS) |
| **Eloquent ORM** | Consultas y relaciones entre modelos |
| **Middleware personalizado** | Protección de rutas por rol |
| **Blade** | Motor de plantillas para vistas |

---

## 🧩 Funcionalidades

### 🔐 Autenticación de Usuarios
- ✅ Registro de nuevos usuarios con validación
- ✅ Inicio y cierre de sesión
- ✅ Validación de credenciales
- ✅ Restricción de acceso a rutas privadas (middleware `auth`)

### 📝 CRUD de Solicitudes (Usuario Normal)
- ✅ Crear nueva solicitud (título, descripción, categoría, prioridad)
- ✅ Listar **solo sus propias** solicitudes
- ✅ Visualizar el detalle de una solicitud
- ✅ Editar una solicitud propia
- ✅ Eliminar una solicitud propia

### 🛡️ Panel Administrativo
- ✅ Visualizar **todas** las solicitudes registradas
- ✅ Consultar los datos del usuario que realizó cada solicitud
- ✅ Cambiar el estado de una solicitud (pendiente → en proceso → resuelto)
- ✅ Filtrar solicitudes por estado
- ✅ Contadores en tiempo real (pendientes, en proceso, resueltas)

### 🔒 Protección de Rutas y Permisos
- ✅ Usuario no autenticado → redirigido al login
- ✅ Usuario normal → **no puede** acceder al panel admin (error 403)
- ✅ Usuario **no puede** modificar/eliminar solicitudes de otros (incluso manipulando la URL)
- ✅ Administrador → acceso total a la gestión general

### ✔️ Validaciones
- ✅ Campos obligatorios con mensajes en español
- ✅ Descripción mínima de 10 caracteres
- ✅ Validación de categorías y prioridades permitidas
- ✅ Validación server-side en todos los formularios

---
