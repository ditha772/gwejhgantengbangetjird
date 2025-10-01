<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
class StudentController extends Controller
{
    public function index()
    {
        $data = Student::all();
        return view('students.index', compact('data'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request) 
    { 
        $request->validate([
            'nisn' => 'required',
             'nama_lengkap' => 'required',
              'tempat_lahir'=> 'required',
               'tanggal_lahir' => 'required|date',
               'alamat' => 'required',
                'jurusan' => 'required',
                'angkatan' => 'required',
                 'no_hp' => 'required',
                 'added_by' => 'required',
                  'is_active' => 'required',
                 ]); 
        Student::create($request->all()); 
        return redirect()->route('students.index')->with('success','Data berhasil ditambah'); }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }
    public function show($id)
{
    $student = Student::findOrFail($id);
    return view('students.show', compact('student'));
}


    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'nisn'          => 'required|unique:students,nisn,' . $student->id,
            'nama_lengkap'  => 'required',
            'tempat_lahir'  => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required',
            'jurusan'       => 'required',
            'angkatan'      => 'required',
            'no_hp'         => 'required',
            'added_by'      => 'required',
            'is_active'     => 'required|boolean',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success','Data berhasil dihapus');
    }

    
public function data()
{
    $students = Student::select(['id','nisn','nama_lengkap','tempat_lahir','tanggal_lahir','alamat','jurusan','angkatan','no_hp','added_by','is_active']);
    return DataTables::of($students)
        ->addColumn('action', function($row){
            return '
                <a href="'.route('students.show',$row->id).'" class="btn btn-info btn-sm">Detail</a>
                <a href="'.route('students.edit',$row->id).'" class="btn btn-warning btn-sm">Edit</a>
                <form action="'.route('students.destroy',$row->id).'" method="POST" style="display:inline-block;">
                    '.csrf_field().method_field("DELETE").'
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin?\')">Delete</button>
                </form>
            ';
        })
        ->rawColumns(['action'])
        ->make(true);
}

}
