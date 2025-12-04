<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aventones</title>
    @stack('styles')
</head>

<body>
    <main class="container">
        <header class="logo">
            <img src="{{ asset('imagenes/logoAventones.png') }}" />
        </header>

        <section class="title">
            <div>
                @yield('titulo')
                <hr />
            </div>
            @yield('botonSesion')
        </section>

        @yield('contenido')

    </main>
</body>

</html>