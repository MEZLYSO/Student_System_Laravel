@extends('layout.app')
@section('title','Estudiantes')

@section('content')

<h1 style="text-align:center; margin-bottom: 20px; color:#333;">
    Editar Estudiante
</h1>

<form action="{{ route('student.update') }}" method="POST"
      style="max-width: 400px; margin: auto; background:#fff; padding:20px; 
             border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);">

    @csrf

    <label for="name" style="display:block; margin-bottom:5px; font-weight:bold;">Nombre</label>
    <input type="text" name="name" id="name" value="{{ $data['name'] }}"
        style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;">

    <label for="email" style="display:block; margin-bottom:5px; font-weight:bold;">Email</label>
    <input type="text" name="email" id="email" value="{{ $data['email'] }}"
        style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;">

    <label for="phone" style="display:block; margin-bottom:5px; font-weight:bold;">Celular</label>
    <input type="text" name="phone" id="phone" value="{{ $data['phone'] }}"
        style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;">

    <label for="language" style="display:block; margin-bottom:5px; font-weight:bold;">Lenguaje</label>
    <input type="text" name="language" id="language" value="{{ $data['language'] }}"
        style="width:100%; padding:10px; margin-bottom:20px; border:1px solid #ccc; border-radius:5px;">

    <button type="submit"
            style="width:100%; padding:12px; background:#007bff; color:white; 
                   font-size:16px; border:none; border-radius:5px; cursor:pointer;">
        Actualizar
    </button>

</form>

@endsection
