@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Siswa</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">+ Tambah Siswa</a>

    <table id="tabelSiswa" class="display table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>NISN</th>
                <th>Nama Lengkap</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Jurusan</th>
                <th>Angkatan</th>
                <th>No HP</th>
                <th>Added By</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@push('scripts')
<!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<!-- DataTables Buttons (export) -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

<!-- PDF & Excel dependencies -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script>
$(document).ready(function(){
    $('#tabelSiswa').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('students.data') }}",
        columns: [
            { data: 'id' },
            { data: 'nisn' },
            { data: 'nama_lengkap' },
            { data: 'tempat_lahir' },
            { data: 'tanggal_lahir' },
            { data: 'alamat' },
            { data: 'jurusan' },
            { data: 'angkatan' },
            { data: 'no_hp' },
            { data: 'added_by' },
            { 
                data: 'is_active',
                render: function(data){
                    return data ? "Aktif" : "Nonaktif";
                }
            },
            { data: 'action', orderable: false, searchable: false }
        ],
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Export Excel',
                className: 'btn btn-success'
            },
            {
                extend: 'pdfHtml5',
                text: 'Export PDF',
                className: 'btn btn-danger'
            },
            {
                extend: 'print',
                text: 'Print',
                className: 'btn btn-secondary'
            }
        ]
    });
});
</script>
@endpush
