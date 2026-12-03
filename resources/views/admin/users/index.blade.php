@extends('admin.template')

@section('title', 'Data Users')

@section('content')
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0">Data Users</h5>
                        <button class="btn btn-primary" id="btnAdd">
                            Tambah User
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped w-100" id="tb_user">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $('#tb_user').DataTable({
                processing: true,
                ajax: {
                    url: '{{ route('list-users') }}',
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN
                    },
                    dataSrc: function(json) {
                        if (json.success) {
                            return json.data;
                        }

                        toastr.error(json.message);
                        return [];
                    },
                    error: function(xhr) {
                        toastr.error('Gagal mengambil data Users.');
                        console.error(xhr.responseText);
                    }
                },

                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: 'name',
                        defaultContent: '-'
                    },
                    {
                        data: 'email',
                        defaultContent: '-'
                    },
                    {
                        data: 'phone',
                        defaultContent: '-'
                    },
                    {
                        data: 'address',
                        defaultContent: '-'
                    },
                    {
                        data: 'role',
                        defaultContent: '-'
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                        <button class="btn btn-warning btn-sm btn-edit"
                            data-id="${row.id}">Edit</button>
                        <button class="btn btn-danger btn-sm btn-delete"
                            data-id="${row.id}">Delete</button>
                    `;
                        }
                    }
                ],

                pageLength: 10,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    zeroRecords: "Data tidak ditemukan",
                    emptyTable: "Belum ada data Users",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                }
            });

        });
    </script>
@endpush
