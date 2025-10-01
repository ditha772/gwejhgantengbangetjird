@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        Detail Siswa
        <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm float-end">Kembali</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td>{{ $student->id }}</td>
            </tr>
            <tr>
                <th>NISN</th>
                <td>{{ $student->nisn }}</td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td>{{ $student->nama_lengkap }}</td>
            </tr>
            <tr>
                <th>Tempat Lahir</th>
                <td>{{ $student->tempat_lahir }}</td>
            </tr>
            <tr>
                <th>Tanggal Lahir</th>
                <td>{{ $student->tanggal_lahir }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $student->alamat }}</td>
            </tr>
            <tr>
                <th>Jurusan</th>
                <td>{{ $student->jurusan }}</td>
            </tr>
            <tr>
                <th>Angkatan</th>
                <td>{{ $student->angkatan }}</td>
            </tr>
            <tr>
                <th>No HP</th>
                <td>{{ $student->no_hp }}</td>
            </tr>
            <tr>
                <th>Added By</th>
                <td>{{ $student->added_by }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if($student->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-danger">Tidak Aktif</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>
@endsection
