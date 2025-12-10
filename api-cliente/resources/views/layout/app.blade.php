<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;">

    <h1 style="text-align: center; color: #333; margin-bottom: 30px;">
        Gestión de Estudiantes
    </h1>

    <div style="text-align: center; margin-bottom: 30px;">
        <a href="" 
           style="display: inline-block; padding: 10px 20px; margin-right: 10px; 
                  background-color: #007bff; color: #fff; text-decoration: none; 
                  border-radius: 5px; font-size: 16px;">
            Actualizar Lista
        </a>

        <a href="{{ route('student.create') }}" 
           style="display: inline-block; padding: 10px 20px; 
                  background-color: #28a745; color: #fff; text-decoration: none; 
                  border-radius: 5px; font-size: 16px;">
            Crear Estudiante
        </a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        @yield('content')
    </div>

</body>
</html>
