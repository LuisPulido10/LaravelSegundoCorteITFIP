<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('/css/bootstrap.min.css')}}">
    <title>Registro</title>
</head>

<body>

    <form action="" method="post" class="py-4">
        @csrf
        <div class="container">
            <div class="mt-4">
                <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" placeholder="Escribe tu nombre">
                 <!--Validaciones son por errores -->
                @error('nombre')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mt-4">
                <input type="email" name="correo" id="correo" class="form-control @error('correo') is-invalid @enderror" placeholder="Escribe tu correo electronico">
                 <!--Validaciones son por errores -->
                @error('correo')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mt-4">
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Escribe tu contraseña">
                 <!--Validaciones son por errores -->
                @error('password')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <!--Alertas son por sesiones -->
            @if(session('error'))
            <div class="alert alert-danger mt-4">
                {{ session('error')}}
            </div>
            @endif

            <!--Alertas son por sesiones -->
            @if(session('success'))
            <div class="alert alert-success mt-4">
                {{ session('success')}}
            </div>
            @endif

            <input type="submit" value="Registrarse" class="btn btn-primary mt-4">
        </div>
    </form>


</body>

</html>