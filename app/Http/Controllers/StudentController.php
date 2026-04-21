<?php
namespace App\Http\Controllers;

use App\Http\Resources\StudentResource;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return new StudentResource($students, 'Success', 'List of students');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim'     => 'required',
            'name'    => 'required',
            'email'   => 'required',
            'address' => 'required',
            'phone'   => 'required',
        ]);

        if ($validator->fails()) {
            return new StudentResource(null, 'Failed', $validator->errors());
        }

        $student = Student::create($request->all());
        return new StudentResource($student, 'Success', 'Student created successfully');
    }

    public function show($id)
    {
        $student = Student::find($id);

        if ($student) {
            return new StudentResource($student, 'Success', 'Student found');
        } else {
            return new StudentResource(null, 'Failed', 'Student not found');
        }
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if ($student) {
            $student->update($request->all());
            return new StudentResource($student, 'Success', 'Student updated successfully');
        } else {
            return new StudentResource(null, 'Failed', 'Student not found');
        }
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if ($student) {
            $student->delete();
            return new StudentResource(null, 'Success', 'Student deleted successfully');
        } else {
            return new StudentResource(null, 'Failed', 'Student not found');
        }
    }
}
