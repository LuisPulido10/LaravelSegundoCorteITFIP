<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('/css/bootstrap.min.css')}}">
    <title>Login</title>
</head>

<body>

    <form action="{{ route('login')}}" method="post">
        @csrf
        <div class="container py-4">
            <div class="mt-4">
                <label for="correo"> Correo:
                    <input
                        type="email"
                        name="correo"
                        id="correo"
                        placeholder="Ingresa tu correo electronico"
                        class="form-control @error('correo') is-invalid @enderror">
                </label>

                @error('correo')
                <div class="invalid-feedback d-block">
                    {{$message}}
                </div>
                @enderror

            </div>

            <div class="mt-4">
                <label for="password"> Contraseña:
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Ingresa tu contraseña"
                        class="form-control @error('correo') is-invalid @enderror">
                </label>
                    @error('password')
                    <div class="invalid-feedback d-block">
                        {{$message}}
                    </div>
                    @enderror
            </div>

                <!--Alertas-->

                @if (session('error'))
                <div class="alert alert-danger mt-4">
                    {{session('error')}}
                </div>
                @endif

                @if (session('success'))
                <div class="alert alert-success mt-4">
                    {{session('success')}}
                </div>
                @endif




            <input type="submit" class="btn btn-primary mt-4">
        </div>

    </form>





</body>

</html>