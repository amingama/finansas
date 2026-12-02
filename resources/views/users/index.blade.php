@extends('layouts.app')

@section('title', 'Jestaun Utilizador')
@section('page_title', 'JESTAUN UTILIZADOR & HAK AKSESU (RBAC)')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="mb-0 text-dark font-weight-bold">
                    <i class="bi bi-people text-primary me-2"></i>Lista Utilizador Sistema
                </h5>
                <span class="text-muted small">Totál: <strong>{{ $users->total() }}</strong> konta utilizador</span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Search & Role Filter Form -->
                <form action="{{ route('users.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 mb-0">
                    <div class="input-group input-group-sm" style="max-width: 260px;">
                        <input type="text" name="search" class="form-control" placeholder="Buka naran, email, username..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>

                    <select name="role_id" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                        <option value="">-- Role Hotu --</option>
                        @foreach($roles as $rl)
                            <option value="{{ $rl->id }}" {{ request('role_id') == $rl->id ? 'selected' : '' }}>
                                {{ $rl->label }}
                            </option>
                        @endforeach
                    </select>

                    @if(request('search') || request('role_id'))
                        <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-danger" title="Hamoos Filtru">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </form>

                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newUserModal">
                    <i class="bi bi-person-plus me-1"></i> Kria Utilizador Foun
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered small align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 40px;" class="text-center">No</th>
                        <th>Naran Kompletu</th>
                        <th>Username</th>
                        <th>Email Institusionál</th>
                        <th>Funsaun / Kargu (Role)</th>
                        <th>Unidade / Diresaun</th>
                        <th>Divizaun</th>
                        <th>Telemovel</th>
                        <th class="text-center" style="width: 90px;">Status</th>
                        <th class="text-center" style="width: 170px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $u)
                    <tr>
                        <td class="text-center text-muted">{{ $users->firstItem() + $index }}</td>
                        <td class="font-weight-bold">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="rounded-circle border shadow-sm flex-shrink-0" style="width: 32px; height: 32px; object-fit: cover;">
                                <div>
                                    {{ $u->name }}
                                    @if($u->id === auth()->id())
                                        <span class="badge bg-secondary ms-1" style="font-size: 0.65rem;">Ita</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td><code>{{ $u->username }}</code></td>
                        <td>{{ $u->email }}</td>
                        <td>
                            @if($u->role && $u->role->name === 'superadmin')
                                <span class="badge bg-danger"><i class="bi bi-shield-lock me-1"></i>Superadmin</span>
                            @elseif($u->role && $u->role->name === 'admin')
                                <span class="badge bg-warning text-dark"><i class="bi bi-shield me-1"></i>Admin</span>
                            @else
                                <span class="badge bg-info text-dark"><i class="bi bi-person me-1"></i>User</span>
                            @endif
                        </td>
                        <td><small>{{ $u->direction ? $u->direction->name : 'Nasionál / Hotu' }}</small></td>
                        <td><small>{{ $u->division ? $u->division->name : '-' }}</small></td>
                        <td>{{ $u->phone ?: '-' }}</td>
                        <td class="text-center">
                            @if($u->status === 'active')
                                <span class="badge bg-success">Ativu</span>
                            @else
                                <span class="badge bg-secondary">Inativu</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <!-- Botao Hadia / Edit -->
                                <button type="button" class="btn btn-outline-warning py-1 px-2" 
                                        title="Hadia Utilizador" 
                                        onclick="openEditUserModal({{ json_encode([
                                            'id' => $u->id,
                                            'name' => $u->name,
                                            'username' => $u->username,
                                            'email' => $u->email,
                                            'role_id' => $u->role_id,
                                            'direction_id' => $u->direction_id,
                                            'division_id' => $u->division_id,
                                            'phone' => $u->phone,
                                            'status' => $u->status,
                                        ]) }})">
                                    <i class="bi bi-pencil-square"></i> Hadia
                                </button>

                                <!-- Botao Toggle Status (Ativa / Desativa) -->
                                @if($u->id !== auth()->id())
                                <form action="{{ route('users.toggle-status', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-{{ $u->status === 'active' ? 'secondary' : 'success' }} py-1 px-2" 
                                            title="{{ $u->status === 'active' ? 'Desativa konta' : 'Ativa konta' }}"
                                            onclick="return confirm('Muda status konta utilizador ne\'e?')">
                                        <i class="bi bi-{{ $u->status === 'active' ? 'person-x' : 'person-check' }}"></i>
                                    </button>
                                </form>
                                @endif

                                <!-- Botao Hamoos / Delete -->
                                @if($u->id !== auth()->id() && $u->username !== 'superadmin' && $u->id !== 1)
                                <button type="button" class="btn btn-outline-danger py-1 px-2" 
                                        title="Hamoos Utilizador" 
                                        onclick="openDeleteUserModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->username }}')">
                                    <i class="bi bi-trash"></i> Hamoos
                                </button>
                                @else
                                <button type="button" class="btn btn-outline-secondary py-1 px-2 opacity-50" disabled title="Konta rasik / Superadmin Prinsipál la bele hamoos">
                                    <i class="bi bi-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">
                            <i class="bi bi-people display-6 d-block mb-2 text-secondary"></i>
                            Laiha dadus utilizador ne'ebé hetan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-light p-2 d-flex flex-wrap justify-content-between align-items-center">
        <span class="small text-muted mb-2 mb-md-0">
            Hatudu {{ $users->firstItem() ?? 0 }} to'o {{ $users->lastItem() ?? 0 }} husi totál {{ $users->total() }} utilizador
        </span>
        {{ $users->links() }}
    </div>
    @endif
</div>

<!-- Modal Kria Utilizador -->
<div class="modal fade" id="newUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-person-plus text-primary me-2"></i>Kria Konta Utilizador Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Naran Kompletu *</label>
                            <input type="text" name="name" class="form-control" placeholder="Ez: João dos Santos" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Username *</label>
                            <input type="text" name="username" class="form-control" placeholder="Ez: joao.santos" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Email Institusionál *</label>
                            <input type="email" name="email" class="form-control" placeholder="joao@finansas.gov.tl" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Password *</label>
                            <input type="password" name="password" class="form-control" placeholder="Mínimu karákter 6" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Funsaun / Papél (Role) *</label>
                            <select name="role_id" class="form-select" required>
                                @foreach($roles as $rl)
                                    <option value="{{ $rl->id }}">{{ $rl->label }} ({{ $rl->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Status *</label>
                            <select name="status" class="form-select" required>
                                <option value="active">Ativu</option>
                                <option value="inactive">Inativu</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Diresaun (Opsionál ba User)</label>
                            <select name="direction_id" id="newUserDirectionId" class="form-select" onchange="loadNewUserDivisions(this.value)">
                                <option value="">-- Diresaun Hotu / Superadmin --</option>
                                @foreach($directions as $dr)
                                    <option value="{{ $dr->id }}">{{ $dr->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Divizaun (Opsionál)</label>
                            <select name="division_id" id="newUserDivisionId" class="form-select" disabled>
                                <option value="">-- Hili Diresaun Uluk --</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted font-weight-bold">Nu. Telemovel</label>
                            <input type="text" name="phone" class="form-control" placeholder="+670 77xxxxxx">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Rai Utilizador</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hadia Utilizador -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Hadia Konta Utilizador: <span id="editUserTitleName" class="text-info"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" id="formEditUser">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Naran Kompletu *</label>
                            <input type="text" name="name" id="editUserName" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Username *</label>
                            <input type="text" name="username" id="editUserUsername" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Email Institusionál *</label>
                            <input type="email" name="email" id="editUserEmail" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Password Foun <small class="text-danger">(Mamuk se la troka)</small></label>
                            <input type="password" name="password" id="editUserPassword" class="form-control" placeholder="Husik mamuk se la troka password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Funsaun / Papél (Role) *</label>
                            <select name="role_id" id="editUserRoleId" class="form-select" required>
                                @foreach($roles as $rl)
                                    <option value="{{ $rl->id }}">{{ $rl->label }} ({{ $rl->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Status *</label>
                            <select name="status" id="editUserStatus" class="form-select" required>
                                <option value="active">Ativu</option>
                                <option value="inactive">Inativu</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Diresaun (Opsionál ba User)</label>
                            <select name="direction_id" id="editUserDirectionId" class="form-select" onchange="loadEditUserDivisions(this.value)">
                                <option value="">-- Diresaun Hotu / Superadmin --</option>
                                @foreach($directions as $dr)
                                    <option value="{{ $dr->id }}">{{ $dr->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Divizaun (Opsionál)</label>
                            <select name="division_id" id="editUserDivisionId" class="form-select" disabled>
                                <option value="">-- Hili Diresaun Uluk --</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted font-weight-bold">Nu. Telemovel</label>
                            <input type="text" name="phone" id="editUserPhone" class="form-control" placeholder="+670 77xxxxxx">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Atualiza Utilizador</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hamoos Utilizador -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasaun Hamoos Utilizador
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" id="formDeleteUser">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <div class="text-danger mb-3">
                        <i class="bi bi-trash3 display-4"></i>
                    </div>
                    <h5>Ita certu hakarak hamoos utilizador ne'e?</h5>
                    <p class="text-muted mb-2">
                        Naran: <strong id="deleteUserName" class="text-dark"></strong><br>
                        Username: <code id="deleteUserUsername"></code>
                    </p>
                    <div class="alert alert-warning small text-start mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Atensaun:</strong> Asaun ne'e sei apaga konta ne'e husi sistema. Se utilizador ne'e iha ona istóriku transasaun finanseira, sistema sei proteje no sujere atu halo de'it inativu/desativa konta.
                    </div>
                </div>
                <div class="modal-footer bg-light border-top justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-trash me-1"></i>Sim, Hamoos Konta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Cascading Dropdown: Diresaun -> Divizaun ba Modal Kria Utilizador Foun
function loadNewUserDivisions(directionId) {
    const divSelect = document.getElementById('newUserDivisionId');
    if (!divSelect) return;

    if (!directionId) {
        divSelect.innerHTML = '<option value="">-- Hili Diresaun Uluk --</option>';
        divSelect.disabled = true;
        return;
    }

    divSelect.innerHTML = '<option value="">Karregando...</option>';
    divSelect.disabled = true;

    fetch('{{ url("/api/cascading/divisions") }}/' + directionId, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        divSelect.innerHTML = '<option value="">-- Hili Divizaun (Opsionál) --</option>';
        if (data.length === 0) {
            divSelect.innerHTML = '<option value="">(Laiha Divizaun ba Diresaun ne\'e)</option>';
        } else {
            data.forEach(d => {
                const label = d.full_name || `${d.code} - ${d.name}`;
                divSelect.innerHTML += `<option value="${d.id}">${label}</option>`;
            });
            divSelect.disabled = false;
        }
    })
    .catch(err => {
        console.error('Erru loadNewUserDivisions:', err);
        divSelect.innerHTML = '<option value="">Erru karrega divizaun</option>';
    });
}

// Cascading Dropdown: Diresaun -> Divizaun ba Modal Hadia Utilizador
function loadEditUserDivisions(directionId, selectedDivisionId = null) {
    const divSelect = document.getElementById('editUserDivisionId');
    if (!divSelect) return;

    if (!directionId) {
        divSelect.innerHTML = '<option value="">-- Hili Diresaun Uluk --</option>';
        divSelect.disabled = true;
        return;
    }

    divSelect.innerHTML = '<option value="">Karregando...</option>';
    divSelect.disabled = true;

    fetch('{{ url("/api/cascading/divisions") }}/' + directionId, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        divSelect.innerHTML = '<option value="">-- Hili Divizaun (Opsionál) --</option>';
        if (data.length === 0) {
            divSelect.innerHTML = '<option value="">(Laiha Divizaun ba Diresaun ne\'e)</option>';
        } else {
            data.forEach(d => {
                const isSel = (selectedDivisionId && String(d.id) === String(selectedDivisionId)) ? 'selected' : '';
                const label = d.full_name || `${d.code} - ${d.name}`;
                divSelect.innerHTML += `<option value="${d.id}" ${isSel}>${label}</option>`;
            });
            divSelect.disabled = false;
        }
    })
    .catch(err => {
        console.error('Erru loadEditUserDivisions:', err);
        divSelect.innerHTML = '<option value="">Erru karrega divizaun</option>';
    });
}

function openEditUserModal(user) {
    const form = document.getElementById('formEditUser');
    form.action = '{{ url("/users") }}/' + user.id;

    document.getElementById('editUserTitleName').innerText = user.name || '';
    document.getElementById('editUserName').value = user.name || '';
    document.getElementById('editUserUsername').value = user.username || '';
    document.getElementById('editUserEmail').value = user.email || '';
    document.getElementById('editUserPassword').value = '';
    document.getElementById('editUserRoleId').value = user.role_id || '';
    document.getElementById('editUserStatus').value = user.status || 'active';
    document.getElementById('editUserDirectionId').value = user.direction_id || '';
    document.getElementById('editUserPhone').value = user.phone || '';

    // Karrega cascading divizaun ba user ne'e
    loadEditUserDivisions(user.direction_id, user.division_id);

    const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
    modal.show();
}

function openDeleteUserModal(id, name, username) {
    const form = document.getElementById('formDeleteUser');
    form.action = '{{ url("/users") }}/' + id;

    document.getElementById('deleteUserName').innerText = name;
    document.getElementById('deleteUserUsername').innerText = username;

    const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
    modal.show();
}
</script>
@endsection
