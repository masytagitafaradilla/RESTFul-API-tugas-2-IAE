<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    // Menampilkan semua mahasiswa
    public function index()
    {
        $students = Student::all();
        return response()->json([
            'message' => 'Success',
            'data' => $students
        ], 200);
    }

    // Menambah mahasiswa baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim'           => 'required|unique:students',
            'nama'          => 'required',
            'prodi'         => 'required',
            'fakultas'      => 'required',
            'email'         => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Failed',
                'errors'  => $validator->errors()
            ], 400);
        }

        $student = Student::create($request->all());
        return response()->json([
            'message' => 'Success',
            'data'    => $student
        ], 201);
    }

    // Mencari mahasiswa dengan ID
    public function show($id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Not Found'], 404);
        }
        return response()->json([
            'message' => 'Success',
            'data'    => $student
        ], 200);
    }

    // Mengubah data mahasiswa
    public function update(Request $request, $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nim'           => 'sometimes|required|unique:students,nim,'.$id,
            'nama'          => 'sometimes|required',
            'prodi'         => 'sometimes|required',
            'fakultas'      => 'sometimes|required',
            'email'         => 'sometimes|required'.$id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Failed',
                'errors'  => $validator->errors()
            ], 400);
        }

        $student->update($request->all());
        return response()->json([
            'message' => 'Success',
            'data'    => $student
        ], 200);
    }

    // Menghapus data mahasiswa
    public function destroy($id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $student->delete();
        return response()->json(['message' => 'Success'], 200);
    }
}