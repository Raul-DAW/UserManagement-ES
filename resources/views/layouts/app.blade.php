<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dwes.HopTo.Org</title>

    <!-- FAVICON -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS PERSONALIZADO -->
    <link rel="stylesheet" href="{{ asset('assets/style/style.css') }}">

    <!-- CSS ADICIONAL DE CADA PÁGINA -->
    @yield('css')

</head>

<body>

    <!-- HEADER Y NAVEGACIÓN -->
    <header class="site-header fixed-top">

        <nav class="navbar navbar-expand-lg container">

            <!-- LOGOTIPO -->
            <a class="navbar-brand fw-bold" href="{{ route('index') }}">
                Dwes.HopTo.Org
            </a>

            <!-- BOTÓN MENÚ RESPONSIVE -->
            <button class="navbar-toggler border-0" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNav"
                    aria-controls="mainNav"
                    aria-expanded="false"
                    aria-label="Menú">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- ELEMENTOS DEL MENÚ -->
            <div class="collapse navbar-collapse" id="mainNav">

                <ul class="navbar-nav ms-auto">

                    <!-- INICIO -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('index') }}">
                            Inicio
                        </a>
                    </li>

                     <li class="nav-item">
                         <a class="nav-link" href="{{ route('about') }}">
                            about
                        </a>
                    </li>

                    <!-- PORTFOLIO -->
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Portfolio
                        </a>
                    </li>

                    <!-- ACERCA DE -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">
                            Acerca de
                        </a>
                    </li>

                    <!-- USUARIO AUTENTICADO -->
                    @auth

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">
                                {{ auth()->user()->name }}
                            </a>
                        </li>

                           <!-- Aqui -->
<!-- Aqui -->
@auth
<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.index') }}">
        {{ auth()->user()->name }}
    </a>
</li>

@if(auth()->user()->rol == 'admin')
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            Dashboard
        </a>
    </li>
@endif
@endauth

                        <!-- CERRAR SESIÓN -->
                        <li class="nav-item">

                            <form method="POST" action="{{ route('logout') }}">

                                @csrf

                                <button type="submit"
                                        class="nav-link border-0 bg-transparent">

                                    Cerrar sesión

                                </button>

                            </form>

                        </li>

                    @else

                        <!-- INICIAR SESIÓN -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                Iniciar sesión
                            </a>
                        </li>

                        <!-- REGISTRO -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                Darse de alta
                            </a>
                        </li>

                    @endauth

                </ul>

            </div>

        </nav>

    </header>


    <!-- CONTENIDO PRINCIPAL -->
    <main class="container py-5">

        <!-- MENSAJE DE ERROR -->
        @error('error')

            <div class="row">

                <div class="col-md-12 mx-auto">

                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>

                </div>

            </div>

        @enderror


        <!-- MENSAJE DE ÉXITO -->
        @session('success')

            <div class="row">

                <div class="col-md-12 mx-auto">

                    <div class="alert alert-info" role="alert">
                        {{ session('success') }}
                    </div>

                </div>

            </div>

        @endsession


        <!-- CONTENIDO DE LAS PÁGINAS -->
        <div class="row">

            <div class="col-lg-8 mx-auto">

                @section('content')

                    <h1 class="mb-4">Bienvenido</h1>

                    <p class="lead">
                        Esta es una página básica con Bootstrap cargado solo por CDN.
                        El header es fijo y el footer queda siempre al fondo.
                    </p>

                    <!-- INFORMACIÓN SOBRE CONTRASEÑAS DE APLICACIÓN DE GMAIL -->
                    <p class="lead">

                        Ruta para crear la contraseña de la aplicación de Gmail,
                        una vez habilitada la verificación en dos pasos:

                        <a href="https://myaccount.google.com/apppasswords"
                           target="_blank"
                           rel="noopener noreferrer">

                            https://myaccount.google.com/apppasswords

                        </a>

                    </p>

                    <div class="alert alert-info" role="alert">
                        Alert.
                    </div>

                @show

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="bg-dark text-white py-4 mt-auto">

        <div class="container">

            <div class="row">

                <!-- COPYRIGHT -->
                <div class="col-md-6">

                    <p class="mb-0">
                        &copy; 2026 Dwes.HopTo.Org.
                        Todos los derechos reservados.
                    </p>

                </div>

                <!-- ENLACES LEGALES -->
                <div class="col-md-6 text-md-end">

                    <a href="#" class="text-white me-3">
                        Política de privacidad
                    </a>

                    <a href="#" class="text-white">
                        Términos
                    </a>

                </div>

            </div>

        </div>

    </footer>


    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JAVASCRIPT ADICIONAL DE CADA PÁGINA -->
    @yield('script')

</body>

</html>
```