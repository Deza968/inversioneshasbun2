<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo }} - Inversiones Hasbun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo 1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo 1.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}">
</head>

<body>
    @include('partials.navbar')

    <main style="min-height: 60vh; display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 20px; padding: 40px; text-align: center;">
        <h1 style="font-size: 48px; color: #ff1f4b;">{{ $titulo }}</h1>
        <p style="font-size: 18px; color: #666;">Próximamente más contenido aquí.</p>
        <a href="{{ url('/productos') }}" style="color: #ff1f4b; font-weight: 600;">&larr; Volver a productos</a>
    </main>

    @include('partials.footer')
</body>

</html>
