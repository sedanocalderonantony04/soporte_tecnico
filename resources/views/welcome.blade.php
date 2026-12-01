<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Solicitudes de Soporte Técnico</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-slate-800 text-lg leading-tight">Soporte Técnico</h1>
                    <p class="text-xs text-slate-500">Sistema de Gestión</p>
                </div>
            </div>

            @if (Route::has('login'))
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                            Ir al Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 text-indigo-600 border border-indigo-600 rounded-lg font-medium hover:bg-indigo-50 transition">
                            Iniciar Sesión
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                                Registrarse
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="gradient-bg text-white py-20">
        <div class="max-w-7xl mx-auto px-6 text-center fade-in">
            <div class="inline-block px-4 py-1.5 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium mb-6">
                🎓 Proyecto Final - Desarrollo Web
            </div>
            <h1 class="text-5xl font-bold mb-6 leading-tight">
                Sistema de Gestión de<br>
                Solicitudes de Soporte Técnico
            </h1>
            <p class="text-xl text-indigo-100 max-w-3xl mx-auto mb-10">
                Plataforma web para registrar, gestionar y dar seguimiento a las solicitudes 
                de soporte técnico de estudiantes y docentes de la institución.
            </p>
            <div class="flex justify-center gap-4 flex-wrap">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-8 py-3.5 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-indigo-50 transition shadow-lg">
                        🚀 Acceder al Sistema
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-8 py-3.5 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-indigo-50 transition shadow-lg">
                        🔐 Iniciar Sesión
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-8 py-3.5 bg-indigo-500 text-white border-2 border-white/30 rounded-lg font-semibold hover:bg-indigo-400 transition">
                            ✨ Crear Cuenta
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-slate-800 mb-3">Funcionalidades del Sistema</h2>
                <p class="text-slate-600 max-w-2xl mx-auto">
                    Desarrollado con Laravel siguiendo el patrón MVC y las mejores prácticas de desarrollo web.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="card-hover bg-slate-50 p-8 rounded-2xl border border-slate-200">
                    <div class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Autenticación Segura</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Registro, inicio y cierre de sesión con validación de credenciales. 
                        Roles diferenciados entre usuarios y administradores.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="card-hover bg-slate-50 p-8 rounded-2xl border border-slate-200">
                    <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Gestión CRUD</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Crear, listar, visualizar, editar y eliminar solicitudes de soporte 
                        con validaciones completas de datos.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="card-hover bg-slate-50 p-8 rounded-2xl border border-slate-200">
                    <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Panel Administrativo</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Visualización de todas las solicitudes, filtros por estado, 
                        contadores en tiempo real y cambio de estados.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="card-hover bg-slate-50 p-8 rounded-2xl border border-slate-200">
                    <div class="w-14 h-14 bg-rose-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Protección de Rutas</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Middleware personalizado para proteger rutas según autenticación 
                        y rol del usuario.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="card-hover bg-slate-50 p-8 rounded-2xl border border-slate-200">
                    <div class="w-14 h-14 bg-cyan-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Base de Datos</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Modelo relacional con Eloquent ORM, migraciones y relaciones 
                        uno a muchos entre usuarios y solicitudes.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="card-hover bg-slate-50 p-8 rounded-2xl border border-slate-200">
                    <div class="w-14 h-14 bg-violet-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Interfaz Moderna</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Diseño limpio y responsive con Tailwind CSS, componentes Blade 
                        reutilizables y experiencia de usuario intuitiva.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CREDENCIALES DEMO -->
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-800 mb-3">Credenciales de Acceso</h2>
                <p class="text-slate-600">Utiliza estas credenciales para probar el sistema</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                <!-- Admin -->
                <div class="bg-white rounded-2xl p-8 border-2 border-indigo-200 shadow-sm">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800 text-lg">Administrador</h3>
                            <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-1 rounded">Acceso Total</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 px-4 bg-slate-50 rounded-lg">
                            <span class="text-sm text-slate-500">Email:</span>
                            <code class="text-sm font-mono text-slate-800 font-semibold">admin@soporte.com</code>
                        </div>
                        <div class="flex justify-between items-center py-2 px-4 bg-slate-50 rounded-lg">
                            <span class="text-sm text-slate-500">Contraseña:</span>
                            <code class="text-sm font-mono text-slate-800 font-semibold">12345678</code>
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="mt-5 block text-center py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                        Ingresar como Admin
                    </a>
                </div>

                <!-- Usuario -->
                <div class="bg-white rounded-2xl p-8 border-2 border-emerald-200 shadow-sm">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800 text-lg">Usuario Normal</h3>
                            <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded">Solicitudes Propias</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 px-4 bg-slate-50 rounded-lg">
                            <span class="text-sm text-slate-500">Email:</span>
                            <code class="text-sm font-mono text-slate-800 font-semibold">juan@soporte.com</code>
                        </div>
                        <div class="flex justify-between items-center py-2 px-4 bg-slate-50 rounded-lg">
                            <span class="text-sm text-slate-500">Contraseña:</span>
                            <code class="text-sm font-mono text-slate-800 font-semibold">12345678</code>
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="mt-5 block text-center py-3 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition">
                        Ingresar como Usuario
                    </a>
                </div>
            </div>

            <div class="text-center mt-6">
                <p class="text-sm text-slate-500">
                    💡 También puedes <a href="{{ route('register') }}" class="text-indigo-600 font-medium hover:underline">crear una cuenta nueva</a>
                </p>
            </div>
        </div>
    </section>

    <!-- TECH STACK -->
    <section class="py-16 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-slate-800 mb-8">Tecnologías Utilizadas</h2>
            <div class="flex flex-wrap justify-center gap-4">
                <div class="px-6 py-3 bg-slate-100 rounded-full text-sm font-medium text-slate-700">
                    🐘 Laravel 11
                </div>
                <div class="px-6 py-3 bg-slate-100 rounded-full text-sm font-medium text-slate-700">
                    💾 MySQL
                </div>
                <div class="px-6 py-3 bg-slate-100 rounded-full text-sm font-medium text-slate-700">
                    🎨 Tailwind CSS
                </div>
                <div class="px-6 py-3 bg-slate-100 rounded-full text-sm font-medium text-slate-700">
                    ⚡ Vite
                </div>
                <div class="px-6 py-3 bg-slate-100 rounded-full text-sm font-medium text-slate-700">
                    🔐 Laravel Breeze
                </div>
                <div class="px-6 py-3 bg-slate-100 rounded-full text-sm font-medium text-slate-700">
                    🏗️ Patrón MVC
                </div>
                <div class="px-6 py-3 bg-slate-100 rounded-full text-sm font-medium text-slate-700">
                    🔗 Eloquent ORM
                </div>
                <div class="px-6 py-3 bg-slate-100 rounded-full text-sm font-medium text-slate-700">
                    🛡️ Middleware
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-800 text-slate-300 py-10">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="w-8 h-8 gradient-bg rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <span class="font-semibold text-white">Sistema de Soporte Técnico</span>
            </div>
            <p class="text-sm text-slate-400 mb-2">
                Proyecto Final - Desarrollo Web con Laravel
            </p>
            <p class="text-sm text-slate-400 mb-4">
                Docente: <span class="text-slate-300 font-medium">Berrios Gomez, Gedion Benjamin</span>
            </p>
            <div class="border-t border-slate-700 pt-4">
                <p class="text-xs text-slate-500">
                    © 2026 - Todos los derechos reservados
                </p>
            </div>
        </div>
    </footer>

</body>
</html>