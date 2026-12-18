<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\students;

class StudentsController extends Controller
{
    public function index()
    {
        $students = students::all();
        //แปลงข้อมูลเป็น json ก่อนและส่งกลับไปยัง client
        return response()->json([
            "success" => true,
            "message" => "ดึงข้อมูลสำเร็จ",
            "data" => $students
        ]);
    }

    //ดึงนักเรียนคนเดียว
    public function show($id)
    {
        $student = students::find($id);
        if (!$student) {
            return response()->json([
                "success" => false,
                "message" => "not found",
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "ดึงข้อมูลสำเร็จ",
            "data" => $student
        ]);

    }
    public function store(Request $request)
    {
        $student = students::create([

            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender
        ]);
        return response()->json([
            "success" => true,
            "message" => "เพิ่มข้อมูลสำเร็จ",
            "data" => $student
        ],201);

    }
    public function update(Request $request, students $student)
    {
        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender
        ]);
        return response()->json([
            "success" => true,
            "message" => "แก้ไขข้อมูลสำเร็จ",
            "data" => $student
        ],200);
    }
    public function delete(students $student)
    {
        $student->delete();
        return response()->json([
            "success" => true,
            "message" => "ลบข้อมูลสำเร็จ",
            "data" => $student
        ],200);
    }
}
