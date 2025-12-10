<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Students; // ¡CORREGIDO! De Student a Students
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentsController extends Controller // ¡CORREGIDO! Minúscula a mayúscula
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Students::all(); // Usa Students (con "s")
        if($students->isEmpty()){
            return response()->json([
                "status" => "error",
                "message" => "No se encontraron estudiantes"
            ], 200);
        }
        return response()->json($students, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email', // Tabla: students
            'phone' => 'required|string|max:20',
            'language' => 'required|string|max:50'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Datos incorrectos',
                'errors' => $validator->errors()
            ], 400);
        }
        
        $student = Students::create([ // Usa Students
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'language' => $request->language,
        ]);
        
        if(!$student){
            return response()->json([
                'status' => 'error',
                'message' => 'Error al crear el estudiante'
            ], 500);
        }
        
        return response()->json([
            'status' => 'success',
            'message' => 'Estudiante creado exitosamente',
            'data' => $student
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Students::find($id); // Usa Students
        if(!$student){
            return response()->json([
                'status' => 'error',
                'message' => 'Estudiante no encontrado'
            ], 404);
        }
        return response()->json($student, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Students::find($id); // Usa Students
        if(!$student){
            return response()->json([
                'status' => 'error',
                'message' => 'Estudiante no encontrado'
            ], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $id,
            'phone' => 'required|string|max:20',
            'language' => 'required|string|max:50'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al validar los datos',
                'errors' => $validator->errors()
            ], 400);
        }
        
        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'language' => $request->language,
        ]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Estudiante actualizado con éxito',
            'data' => $student
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Students::find($id); // Usa Students
        if(!$student){
            return response()->json([
                'status' => 'error',
                'message' => 'Estudiante no encontrado'
            ], 404);
        }
        
        $student->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Estudiante eliminado exitosamente'
        ], 200);
    }

    public function updatePart(Request $request, $id)
    {
        //
        $student = Students::find($id);
        if(!$student){
            return response()->json([
                'status' => 'error',
                'message' => 'Estudiante no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => '',
            'email' => 'email',
            'phone' => '',
            'language' => '',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al validar los datos',
                'errors' => $validator->errors()
            ], 400);
        }

        if($request->has('name')){
            $student->name = $request->name;
        }
        if($request->has('email')){
            $student->email = $request->email;
        }
        if($request->has('phone')){
            $student->phone = $request->phone;
        }
        if($request->has('language')){
            $student->language = $request->language;
        }

        $student->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Estudiante actualizado parcialmente con éxito',
            'data' => $student
        ], 200);
    }

}