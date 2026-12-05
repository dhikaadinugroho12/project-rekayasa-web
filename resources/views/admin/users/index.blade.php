@extends('admin.template')

@section('title', 'Data Users')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5>Data Users</h5>
                    <small class="text-muted">Kelola akun administrator dan pengguna.</small>
                </div>
                <button class="btn btn-primary" id="btnAdd">
                    + Tambah User
                </button>
            </div>

            <div id="userAlert" class="alert d-none"></div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tb_user">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="userModal" class="user-modal">
        <div class="user-modal-backdrop" data-close-modal></div>

        <div class="user-modal-dialog">
            <div class="p-3 border-bottom d-flex justify-content-between">
                <h5 id="userModalTitle">Tambah User</h5>
                <button type="button" class="btn-close" data-close-modal></button>
            </div>

            <form id="userForm">
                <div class="p-3">
                    <div id="formErrors" class="alert alert-danger d-none"></div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input id="userName" type="text" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input id="userEmail" type="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input id="userPassword" type="password" class="form-control">
                        <small class="text-muted" id="passwordHint">
                            Minimal 8 karakter
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telepon</label>
                        <input id="userPhone" type="text" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea id="userAddress" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select id="userRole" class="form-select">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>

                <div class="p-3 border-top text-end">
                    <button type="button" class="btn btn-secondary" data-close-modal>
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnSaveUser">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <style>
        .user-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1060;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }

        .user-modal.show {
            display: flex;
        }

        .user-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .48);
        }

        .user-modal-dialog {
            position: relative;
            width: 100%;
            max-width: 540px;
            max-height: 92vh;
            overflow: auto;
            background: white;
            border-radius: 10px;
        }
    </style>

    <script>
        $(function() {
            const apiBase = @json(url('/api/users'));
            const listUrl = @json(route('list-users'));
            const token = document.querySelector('meta[name="api-token"]')?.content || '';

            let editingId = null;

            function headers() {
                return {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                };
            }

            function showAlert(message, type = 'success') {
                $('#userAlert')
                    .removeClass('d-none alert-success alert-danger')
                    .addClass('alert-' + type)
                    .text(message);
            }

            function openModal(edit = false, row = null) {
                $('#userForm')[0].reset();
                $('#formErrors').addClass('d-none').empty();

                editingId = edit ? row.id : null;

                $('#userModalTitle').text(edit ? 'Edit User' : 'Tambah User');
                $('#userPassword').prop('required', !edit);

                $('#passwordHint').text(
                    edit ? 'Kosongkan jika tidak ingin mengganti password' : 'Minimal 8 karakter'
                );

                if (edit) {
                    $('#userName').val(row.name);
                    $('#userEmail').val(row.email);
                    $('#userPhone').val(row.phone);
                    $('#userAddress').val(row.address);
                    $('#userRole').val(row.role);
                }

                $('#userModal').addClass('show');
            }

            function closeModal() {
                $('#userModal').removeClass('show');
            }

            function showErrors(xhr) {
                let messages = [];

                if (xhr.responseJSON?.errors) {
                    Object.values(xhr.responseJSON.errors).forEach(items => {
                        messages.push(...items);
                    });
                } else {
                    messages.push(xhr.responseJSON?.message || 'Permintaan gagal.');
                }

                $('#formErrors')
                    .removeClass('d-none')
                    .text(messages.join(' '));
            }

            if (!token) {
                showAlert('Token API tidak ditemukan. Silakan login kembali.', 'danger');
            }

            const table = $('#tb_user').DataTable({
                processing: true,
                ajax: {
                    url: listUrl,
                    type: 'GET',
                    headers: headers(),
                    dataSrc: function(json) {
                        return json.success ? json.data : [];
                    },
                    error: function() {
                        showAlert('Gagal mengambil data Users.', 'danger');
                    }
                },
                columns: [{
                        data: null,
                        render: (data, type, row, meta) => meta.row + 1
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
                        render: function(data, type, row) {
                            return `
                        <button class="btn btn-warning btn-sm btn-edit">Edit</button>
                        <button class="btn btn-danger btn-sm btn-delete">Hapus</button>
                    `;
                        }
                    }
                ],
                pageLength: 10
            });

            $('#btnAdd').on('click', function() {
                openModal(false);
            });

            $('[data-close-modal]').on('click', closeModal);

            $('#userForm').on('submit', function(e) {
                e.preventDefault();

                const payload = {
                    name: $('#userName').val().trim(),
                    email: $('#userEmail').val().trim(),
                    password: $('#userPassword').val(),
                    phone: $('#userPhone').val().trim(),
                    address: $('#userAddress').val().trim(),
                    role: $('#userRole').val()
                };

                if (editingId && !payload.password) {
                    delete payload.password;
                }

                const button = $('#btnSaveUser')
                    .prop('disabled', true)
                    .text('Menyimpan...');

                $.ajax({
                    url: editingId ? `${apiBase}/${editingId}` : apiBase,
                    method: editingId ? 'PUT' : 'POST',
                    headers: headers(),
                    data: payload
                }).done(function(response) {
                    closeModal();
                    table.ajax.reload(null, false);
                    showAlert(response.message);
                }).fail(showErrors).always(function() {
                    button.prop('disabled', false).text('Simpan');
                });
            });

            $('#tb_user').on('click', '.btn-edit', function() {
                const row = table.row($(this).closest('tr')).data();

                if (row) {
                    openModal(true, row);
                }
            });

            $('#tb_user').on('click', '.btn-delete', function() {
                const row = table.row($(this).closest('tr')).data();

                if (!row || !confirm(`Yakin ingin menghapus user "${row.name}"?`)) {
                    return;
                }

                $.ajax({
                    url: `${apiBase}/${row.id}`,
                    method: 'DELETE',
                    headers: headers()
                }).done(function(response) {
                    table.ajax.reload(null, false);
                    showAlert(response.message);
                }).fail(function(xhr) {
                    showAlert(
                        xhr.responseJSON?.message || 'User gagal dihapus.',
                        'danger'
                    );
                });
            });
        });
    </script>
@endpush
