@extends('layouts.app')

@section('title', 'Audit Trail & Históriku')
@section('page_title', 'AUDIT TRAIL & HISTÓRIKU TRANSASAUN')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white border-bottom p-0">
        <ul class="nav nav-tabs card-header-tabs m-0 border-0">
            <li class="nav-item">
                <a href="{{ route('audit.index', ['tab' => 'audit']) }}" class="nav-link py-3 px-4 font-weight-bold {{ $tab === 'audit' ? 'active text-primary' : 'text-muted' }}">
                    <i class="bi bi-shield-check me-2"></i> Audit Trail Mudansa Dadus
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('audit.index', ['tab' => 'transactions']) }}" class="nav-link py-3 px-4 font-weight-bold {{ $tab === 'transactions' ? 'active text-primary' : 'text-muted' }}">
                    <i class="bi bi-list-columns-reverse me-2"></i> Históriku Transasaun Finanseiru
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body p-3">
        <!-- Filter Form -->
        <form action="{{ route('audit.index') }}" method="GET" class="row g-2 align-items-center mb-3">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="col-md-3 col-6">
                <select name="user_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Utilizador Hotu --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->username }})
                        </option>
                    @endforeach
                </select>
            </div>

            @if($tab === 'audit')
            <div class="col-md-3 col-6">
                <select name="action" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Asaun Hotu --</option>
                    <option value="CREATE" {{ request('action') == 'CREATE' ? 'selected' : '' }}>CREATE</option>
                    <option value="UPDATE" {{ request('action') == 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                    <option value="DELETE" {{ request('action') == 'DELETE' ? 'selected' : '' }}>DELETE</option>
                    <option value="REVERSE" {{ request('action') == 'REVERSE' ? 'selected' : '' }}>REVERSE</option>
                    <option value="LOGIN" {{ request('action') == 'LOGIN' ? 'selected' : '' }}>LOGIN</option>
                    <option value="LOGOUT" {{ request('action') == 'LOGOUT' ? 'selected' : '' }}>LOGOUT</option>
                </select>
            </div>
            @else
            <div class="col-md-3 col-6">
                <select name="transaction_type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tipu Transasaun Hotu --</option>
                    <option value="ALLOCATION">ALLOCATION</option>
                    <option value="COMMITMENT">COMMITMENT</option>
                    <option value="OBLIGATION">OBLIGATION</option>
                    <option value="EXPENDITURE">EXPENDITURE</option>
                    <option value="REVERSAL">REVERSAL</option>
                </select>
            </div>
            @endif

            <div class="col-md-2 col-6">
                <button type="submit" class="btn btn-sm btn-outline-primary w-100">Filtru</button>
            </div>
        </form>

        @if($tab === 'audit')
            <!-- Audit Table -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered small align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Data & Horas</th>
                            <th>Asaun</th>
                            <th>Tabela</th>
                            <th>ID Record</th>
                            <th>Koluna</th>
                            <th>Valór Antes</th>
                            <th>Valór Depois</th>
                            <th>Razaun / Justifikasaun</th>
                            <th>IP Address</th>
                            <th>Utilizador</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($audits as $a)
                        <tr>
                            <td>{{ $a->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                                @if($a->action === 'CREATE')
                                    <span class="badge bg-success">CREATE</span>
                                @elseif($a->action === 'UPDATE')
                                    <span class="badge bg-warning text-dark">UPDATE</span>
                                @elseif($a->action === 'REVERSE')
                                    <span class="badge bg-danger">REVERSE</span>
                                @elseif($a->action === 'LOGIN')
                                    <span class="badge bg-info text-dark">LOGIN</span>
                                @else
                                    <span class="badge bg-secondary">{{ $a->action }}</span>
                                @endif
                            </td>
                            <td><code>{{ $a->table_name }}</code></td>
                            <td>#{{ $a->record_id }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $a->column_name }}</span></td>
                            <td class="text-truncate" style="max-width: 140px;" title="{{ $a->old_value }}">{{ $a->old_value ?: '-' }}</td>
                            <td class="text-truncate" style="max-width: 140px;" title="{{ $a->new_value }}">{{ $a->new_value ?: '-' }}</td>
                            <td>{{ $a->reason }}</td>
                            <td><small class="text-muted">{{ $a->ip_address }}</small></td>
                            <td><strong>{{ $a->user ? $a->user->name : 'Sístema' }}</strong></td>
                        </tr>
                        @empty
                        <tr><td colspan="10" class="text-center py-5 text-muted">Laiha dadus audit trail.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $audits->links() }}</div>
        @else
            <!-- Transactions Table -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered small align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Data & Horas</th>
                            <th>Tipu Transasaun</th>
                            <th>Liña Orsamentu</th>
                            <th>Diresaun / Divizaun</th>
                            <th class="text-end">Montante Antes ($)</th>
                            <th class="text-end">Mudansa ($)</th>
                            <th class="text-end">Montante Depois ($)</th>
                            <th>Nota Transasaun</th>
                            <th>Operadór</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $t)
                        <tr>
                            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">{{ $t->transaction_type }}</span></td>
                            <td>
                                <a href="{{ route('budgets.show', $t->budget_id) }}" class="font-weight-bold">
                                    NO: {{ $t->budget ? $t->budget->excel_no : '-' }}
                                </a>
                            </td>
                            <td><small>{{ $t->budget && $t->budget->direction ? $t->budget->direction->code : '-' }}</small></td>
                            <td class="text-end font-monospace">${{ number_format($t->amount_before, 2) }}</td>
                            <td class="text-end font-monospace font-weight-bold {{ $t->amount_change < 0 ? 'text-danger' : 'text-success' }}">
                                ${{ number_format($t->amount_change, 2) }}
                            </td>
                            <td class="text-end font-monospace font-weight-bold">${{ number_format($t->amount_after, 2) }}</td>
                            <td>{{ $t->notes }}</td>
                            <td>{{ $t->user ? $t->user->name : 'Sístema' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="9" class="text-center py-5 text-muted">Laiha rejistu transasaun finanseiru.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $transactions->links() }}</div>
        @endif
    </div>
</div>
@endsection
