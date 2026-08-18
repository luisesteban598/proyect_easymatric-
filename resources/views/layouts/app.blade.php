<!--<!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EasyMatric - Sistema de Matrícula Escolar')</title>
    
    Bootstrap 5 CSS
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <! Font Awesome 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --info-color: #16a085;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ecf0f1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background-color: var(--primary-color);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .sidebar {
            background-color: white;
            box-shadow: 2px 0 4px rgba(0,0,0,0.1);
            min-height: calc(100vh - 56px);
            padding: 20px 0;
        }
        
        .sidebar .nav-link {
            color: #555;
            padding: 10px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar .nav-link:hover {
            background-color: #f8f9fa;
            border-left-color: var(--secondary-color);
            color: var(--secondary-color);
        }
        
        .sidebar .nav-link.active {
            background-color: #f8f9fa;
            border-left-color: var(--secondary-color);
            color: var(--secondary-color);
            font-weight: 600;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
        }
        
        .page-header {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-header h1 {
            margin: 0;
            color: var(--primary-color);
            font-weight: 700;
        }
        
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: none;
            border-radius: 4px;
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
        }
        
        .table {
            background-color: white;
        }
        
        .table thead th {
            background-color: #f8f9fa;
            border-top: none;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .btn {
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .form-control, .form-select {
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .badge {
            font-weight: 500;
            padding: 5px 10px;
        }
        
        .alert {
            border: none;
            border-radius: 4px;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        
        .action-buttons .btn {
            padding: 5px 12px;
            font-size: 0.875rem;
        }
        
        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 40px;
        }
        
        .section-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--secondary-color);
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            color: #ddd;
        }
    </style>
    
    @yield('styles')
    </head>
    <body>
     Navbar 
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('rols.index') }}">
                <i class="fas fa-graduation-cap"></i> EasyMatric
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-user"></i> Usuario
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid" style="flex: 1; display: flex;">
        <!-- Sidebar -
        <div class="col-md-2 sidebar d-none d-md-block">
            <nav class="nav flex-column">
                <div class="h6 px-3 py-2 text-muted text-uppercase">Configuración</div>
                <a class="nav-link {{ request()->routeIs('rols.*') ? 'active' : '' }}" href="{{ route('rols.index') }}">
                    <i class="fas fa-crown"></i> Roles
                </a>
                <a class="nav-link {{ request()->routeIs('institutions.*') ? 'active' : '' }}" href="{{ route('institutions.index') }}">
                    <i class="fas fa-building"></i> Instituciones
                </a>
                <a class="nav-link {{ request()->routeIs('requirements.*') ? 'active' : '' }}" href="{{ route('requirements.index') }}">
                    <i class="fas fa-list-check"></i> Requisitos
                </a>

                <div class="h6 px-3 py-2 mt-3 text-muted text-uppercase">Usuarios</div>
                <a class="nav-link {{ request()->routeIs('system-users.*') ? 'active' : '' }}" href="{{ route('system-users.index') }}">
                    <i class="fas fa-users-cog"></i> Usuarios Sistema
                </a>
                <a class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}" href="{{ route('teachers.index') }}">
                    <i class="fas fa-chalkboard-user"></i> Docentes
                </a>
                <a class="nav-link {{ request()->routeIs('guardians.*') ? 'active' : '' }}" href="{{ route('guardians.index') }}">
                    <i class="fas fa-person-hiking"></i> Acudientes
                </a>

                <div class="h6 px-3 py-2 mt-3 text-muted text-uppercase">Académico</div>
                <a class="nav-link {{ request()->routeIs('modules.*') ? 'active' : '' }}" href="{{ route('modules.index') }}">
                    <i class="fas fa-book"></i> Módulos
                </a>
                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">
                    <i class="fas fa-book-open"></i> Cursos
                </a>

                <div class="h6 px-3 py-2 mt-3 text-muted text-uppercase">Estudiantes</div>
                <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                    <i class="fas fa-user-graduate"></i> Estudiantes
                </a>
                <a class="nav-link {{ request()->routeIs('grades.*') ? 'active' : '' }}" href="{{ route('grades.index') }}">
                    <i class="fas fa-star"></i> Calificaciones
                </a>
                <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}" href="{{ route('enrollments.index') }}">
                    <i class="fas fa-clipboard-list"></i> Matrículas
                </a>
            </nav>
        </div>

         Main Content -
        <div class="col-md-10 main-content">
            @if ($message = session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($message = session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <! Footer 
    <footer class="footer">
        <p>&copy; 2026 EasyMatric - Sistema de Matrícula Escolar. Todos los derechos reservados.</p>
    </footer>

    < Bootstrap JS -
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
    </body>
    </html>
-->
