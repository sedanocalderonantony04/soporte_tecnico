# 🎫 Sistema de Gestión de Solicitudes de Soporte Técnico

Proyecto final de Desarrollo Web con Laravel — Institución Educativa

**Docente:** Berrios Gomez, Gedion Benjamin

---

## 📌 Descripción

Plataforma web para registrar y gestionar solicitudes de soporte técnico de
estudiantes y docentes. Reemplaza el método verbal/mensajes por un sistema
con seguimiento, roles y panel administrativo.

## 🛠️ Tecnologías

- Laravel 11 (Framework MVC)
- MySQL 8 (Base de datos)
- Laravel Breeze (Autenticación)
- Tailwind CSS + Vite (Interfaz)
- Eloquent ORM (Relaciones)
- Middleware personalizado (Roles)

## 🧩 Funcionalidades

### Autenticación
- ✅ Registro, inicio y cierre de sesión
- ✅ Validación de credenciales
- ✅ Restricción de acceso a rutas privadas

### CRUD de Solicitudes (usuario normal)
- ✅ Crear solicitud (título, descripción, categoría, prioridad)
- ✅ Listar, ver, editar y eliminar **solo sus propias solicitudes**

### Panel Administrativo
- ✅ Ver todas las solicitudes con datos del usuario
- ✅ Cambiar estado (pendiente / en proceso / resuelto)
- ✅ Filtrar por estado
- ✅ Contadores en tiempo real

### Seguridad
- ✅ Middleware `auth` (sesión) y `admin` (rol)
- ✅ Verificación de propiedad en cada acción (incluso manipulando URL)
- ✅ Validaciones server-side con mensajes en español

## 🗄️ Modelo de datos
