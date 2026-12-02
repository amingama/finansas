@extends('layouts.app')

@section('page_title', 'QUADRO INFORMASAUN DIGITAL (DIGITAL NOTICE BOARD)')

@section('styles')
<style>
    .notice-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0369a1 100%);
        border-radius: 12px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .notice-card {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        transition: all 0.2s ease-in-out;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        position: relative;
    }
    .notice-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }

    .notice-card.border-critical {
        border-left: 5px solid #dc2626 !important;
    }
    .notice-card.border-urgent {
        border-left: 5px solid #f59e0b !important;
    }
    .notice-card.border-important {
        border-left: 5px solid #2563eb !important;
    }
    .notice-card.border-normal {
        border-left: 5px solid #94a3b8 !important;
    }

    .notice-card-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
    }

    .pulse-badge {
        animation: pulse 1.8s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.05); opacity: 0.85; }
        100% { transform: scale(1); opacity: 1; }
    }

    .category-pill-btn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 5px 14px;
        border-radius: 20px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .category-pill-btn:hover {
        background-color: #f1f5f9;
        color: #0f172a;
    }
    .category-pill-btn.active {
        background-color: #1e3a8a;
        color: #ffffff;
        border-color: #1e3a8a;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    <!-- Hero Header Banner -->
    <div class="notice-hero d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-warning text-dark font-weight-bold px-2 py-1"><i class="bi bi-broadcast me-1"></i> OFISIÁL DGFO</span>
                <span class="text-white text-opacity-75 small">Zona Oras: Timor-Leste (Asia/Dili, UTC+9)</span>
            </div>
            <h3 class="font-weight-bold mb-1 text-white">Quadro Informasaun Digital</h3>
            <p class="mb-0 text-white text-opacity-90 small" style="max-width: 650px;">
                Fatin ofisiál ba anúnsiu, avizu, komunikadu, reuniaun, atividade no informasaun importante husi Ministériu do Interior ba funsionáriu hotu-hotu.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('notices.create') }}" class="btn btn-warning font-weight-bold px-3 py-2 shadow-sm d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Publika Informasaun</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Quick Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-megaphone-fill fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Ativu & Válidu</div>
                    <div class="h5 mb-0 font-weight-bold text-dark">{{ $totalActive }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Urxente / Krítiku</div>
                    <div class="h5 mb-0 font-weight-bold text-danger">{{ $totalCritical }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-clock-history fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Atu Remata (≤3 Loron)</div>
                    <div class="h5 mb-0 font-weight-bold text-warning">{{ $totalExpiringSoon }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-folder-check fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Kategoria</div>
                    <div class="h5 mb-0 font-weight-bold text-dark">{{ $categories->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs & Search Toolbar -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-3 pb-3 border-bottom">
                <!-- Status Tabs -->
                <ul class="nav nav-pills gap-1">
                    <li class="nav-item">
                        <a href="{{ route('notices.index', array_merge(request()->query(), ['tab' => 'active'])) }}" class="nav-link py-1.5 px-3 small font-weight-bold {{ $tab === 'active' ? 'active bg-primary' : 'text-dark' }}">
                            <i class="bi bi-broadcast me-1"></i> Ativu & Válidu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('notices.index', array_merge(request()->query(), ['tab' => 'all'])) }}" class="nav-link py-1.5 px-3 small font-weight-bold {{ $tab === 'all' ? 'active bg-primary' : 'text-dark' }}">
                            <i class="bi bi-grid me-1"></i> Hotu-hotu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('notices.index', array_merge(request()->query(), ['tab' => 'expired'])) }}" class="nav-link py-1.5 px-3 small font-weight-bold {{ $tab === 'expired' ? 'active bg-primary' : 'text-dark' }}">
                            <i class="bi bi-calendar-x me-1"></i> Remata Ona
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a href="{{ route('notices.index', array_merge(request()->query(), ['tab' => 'draft'])) }}" class="nav-link py-1.5 px-3 small font-weight-bold {{ $tab === 'draft' ? 'active bg-primary' : 'text-dark' }}">
                            <i class="bi bi-pencil-square me-1"></i> Rascunhu ({{ $totalDrafts }})
                        </a>
                    </li>
                    @endif
                </ul>

                <!-- Search form -->
                <form action="{{ route('notices.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    @if(request('category_id')) <input type="hidden" name="category_id" value="{{ request('category_id') }}"> @endif
                    <div class="input-group input-group-sm" style="min-width: 260px;">
                        <input type="text" name="search" class="form-control" placeholder="Buka títulu, autor..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                    @if(request()->hasAny(['search', 'category_id', 'importance', 'direction_id']))
                        <a href="{{ route('notices.index', ['tab' => $tab]) }}" class="btn btn-sm btn-outline-danger" title="Hamoos Filtru"><i class="bi bi-x-circle"></i></a>
                    @endif
                </form>
            </div>

            <!-- Categories Horizontal Pills -->
            <div class="d-flex align-items-center gap-2 overflow-auto pb-1" style="scrollbar-width: none;">
                <span class="small font-weight-bold text-muted text-nowrap"><i class="bi bi-tags me-1"></i> Kategoria:</span>
                <a href="{{ route('notices.index', array_merge(request()->except('category_id'), ['tab' => $tab])) }}" 
                   class="category-pill-btn {{ !request('category_id') ? 'active' : '' }}">
                    Hotu-hotu
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('notices.index', array_merge(request()->except('category_id'), ['category_id' => $cat->id, 'tab' => $tab])) }}" 
                   class="category-pill-btn {{ request('category_id') == $cat->id ? 'active' : '' }}">
                    <i class="bi {{ $cat->icon }}"></i> {{ $cat->name }}
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Notices Grid (Cards) -->
    @if($notices->isEmpty())
        <div class="card border-0 shadow-sm rounded-3 p-5 text-center bg-white my-4">
            <div class="text-muted mb-3"><i class="bi bi-clipboard-x fs-1 opacity-50"></i></div>
            <h5 class="font-weight-bold text-dark">La iha informasaun ne'ebé disponivel</h5>
            <p class="text-muted small">Seidauk iha anúnsiu ka avizu tuir kritériu ne'ebé Ita hili.</p>
            @if(auth()->user()->isAdmin())
                <div class="mt-2">
                    <a href="{{ route('notices.create') }}" class="btn btn-primary btn-sm px-3 rounded-pill font-weight-bold">
                        <i class="bi bi-plus-circle me-1"></i> Publika Informasaun Agora
                    </a>
                </div>
            @endif
        </div>
    @else
        <div class="row g-4 mb-4">
            @foreach($notices as $notice)
                @php
                    $imp = $notice->getImportanceBadge();
                    $borderClass = match($notice->importance) {
                        'critical' => 'border-critical',
                        'urgent' => 'border-urgent',
                        'important' => 'border-important',
                        default => 'border-normal',
                    };
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="notice-card {{ $borderClass }} shadow-sm">
                        <!-- Image if present -->
                        @if($notice->image_url)
                            <img src="{{ $notice->image_url }}" alt="{{ $notice->title }}" class="notice-card-img">
                        @endif

                        <div class="card-body p-3 d-flex flex-column flex-grow-1">
                            <!-- Category and Importance Tags -->
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="badge bg-{{ $notice->category ? $notice->category->color : 'primary' }} bg-opacity-10 text-{{ $notice->category ? $notice->category->color : 'primary' }} border border-{{ $notice->category ? $notice->category->color : 'primary' }} border-opacity-25 rounded-pill px-2.5 py-1 small">
                                    <i class="bi {{ $notice->category ? $notice->category->icon : 'bi-info-circle' }} me-1"></i>
                                    {{ $notice->category ? $notice->category->name : 'Geral' }}
                                </span>

                                <div class="d-flex align-items-center gap-1">
                                    @if($notice->is_pinned)
                                        <span class="badge bg-secondary text-white" title="Fixu iha leten"><i class="bi bi-pin-angle-fill"></i></span>
                                    @endif
                                    @if($notice->isNew())
                                        <span class="badge bg-success text-white font-weight-bold pulse-badge" style="font-size: 0.65rem;">FOUN</span>
                                    @endif
                                    <span class="badge {{ $imp['class'] }} px-2 py-1" style="font-size: 0.68rem;">
                                        <i class="bi {{ $imp['icon'] }} me-1"></i> {{ $imp['label'] }}
                                    </span>
                                </div>
                            </div>

                            <!-- Title -->
                            <h5 class="card-title font-weight-bold text-dark mb-2" style="font-size: 1rem; line-height: 1.35;">
                                <a href="javascript:void(0)" onclick="openNoticeModal({{ $notice->id }})" class="text-dark text-decoration-none hover-primary">
                                    {{ $notice->title }}
                                </a>
                            </h5>

                            <!-- Author & Department -->
                            <div class="text-muted small mb-2 d-flex align-items-center gap-2" style="font-size: 0.75rem;">
                                <span><i class="bi bi-person me-1"></i>{{ $notice->author_name }}</span>
                                <span>&bull;</span>
                                <span class="text-truncate" style="max-width: 140px;">{{ $notice->author_department ?: 'DGFO' }}</span>
                            </div>

                            <!-- Summary -->
                            <p class="card-text text-secondary small flex-grow-1 mb-3" style="font-size: 0.82rem; line-height: 1.45;">
                                {{ $notice->summary ?: Str::limit(strip_tags($notice->content), 120) }}
                            </p>

                            <!-- Date & Validity Info -->
                            <div class="pt-2 border-top mt-auto d-flex align-items-center justify-content-between text-muted" style="font-size: 0.72rem;">
                                <span><i class="bi bi-calendar3 me-1"></i>{{ $notice->published_at ? $notice->published_at->format('d/m/Y') : $notice->created_at->format('d/m/Y') }}</span>
                                @if($notice->valid_until)
                                    <span class="{{ $notice->isExpired() ? 'text-danger font-weight-bold' : ($notice->isExpiringSoon() ? 'text-warning font-weight-bold' : '') }}">
                                        <i class="bi bi-hourglass-split me-1"></i>Val: {{ $notice->valid_until->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span><i class="bi bi-infinity me-1"></i>Sem Limite</span>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex align-items-center justify-content-between gap-2 mt-3 pt-2">
                                <button type="button" class="btn btn-sm btn-outline-primary px-3 rounded-pill font-weight-bold d-flex align-items-center gap-1" onclick="openNoticeModal({{ $notice->id }})">
                                    <i class="bi bi-book-half"></i>
                                    <span>LEE INFORMASAUN</span>
                                </button>

                                <div class="d-flex align-items-center gap-1">
                                    @if($notice->attachments->isNotEmpty())
                                        <a href="{{ $notice->attachments->first()->download_url }}" class="btn btn-sm btn-outline-secondary rounded-circle p-1.5" title="Download Anexu: {{ $notice->attachments->first()->file_name }}">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @endif

                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('notices.edit', $notice->id) }}" class="btn btn-sm btn-light border text-secondary rounded-circle p-1.5" title="Edita Informasaun">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('notices.destroy', $notice->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Ita certu hakarak hamoos informasaun ne\'e?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger rounded-circle p-1.5" title="Hamoos">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $notices->links() }}
        </div>
    @endif
</div>

<!-- ============================================== -->
<!-- MODAL: DETALHE INFORMASAUN (QUICK VIEW)        -->
<!-- ============================================== -->
<div class="modal fade" id="modalNoticeDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header px-4 py-3" id="modalNoticeHeader" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: #ffffff;">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge" id="modalNoticeImportanceBadge">NORMAL</span>
                    <span class="badge bg-white bg-opacity-20 text-white" id="modalNoticeCategoryBadge">Kategoria</span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 py-3">
                <div class="text-center py-4 d-none" id="modalNoticeLoading">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>

                <div id="modalNoticeContentBox">
                    <h4 class="font-weight-bold text-dark mb-2" id="modalNoticeTitle">-</h4>
                    
                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small pb-3 mb-3 border-bottom" style="font-size: 0.78rem;">
                        <div><i class="bi bi-person-fill text-primary me-1"></i> <strong id="modalNoticeAuthor">-</strong></div>
                        <div><i class="bi bi-building text-secondary me-1"></i> <span id="modalNoticeDepartment">-</span></div>
                        <div><i class="bi bi-calendar-event text-info me-1"></i> <span id="modalNoticePublishedAt">-</span></div>
                        <div><i class="bi bi-hourglass-split text-warning me-1"></i> Validade: <span id="modalNoticeValidUntil">-</span></div>
                        <div><i class="bi bi-eye text-muted me-1"></i> <span id="modalNoticeViewsCount">0</span> leetura</div>
                    </div>

                    <!-- Featured Image Banner -->
                    <div class="mb-3 text-center d-none" id="modalNoticeImageContainer">
                        <img src="" id="modalNoticeImage" class="img-fluid rounded shadow-sm" style="max-height: 320px; width: 100%; object-fit: cover;">
                    </div>

                    <!-- Full Body Content -->
                    <div class="text-dark mb-4" id="modalNoticeBody" style="font-size: 0.95rem; line-height: 1.7;">
                        -
                    </div>

                    <!-- Attachments List -->
                    <div class="card bg-light border-0 rounded-3 p-3 d-none" id="modalNoticeAttachmentsCard">
                        <h6 class="font-weight-bold text-dark mb-2 small"><i class="bi bi-paperclip me-1"></i> Dokumentu & Arkivu Aneksu:</h6>
                        <div class="d-flex flex-column gap-2" id="modalNoticeAttachmentsList">
                            <!-- Populated via JS -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-2 border-top">
                <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Taka</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function openNoticeModal(noticeId) {
        const modalEl = document.getElementById('modalNoticeDetail');
        const modal = new bootstrap.Modal(modalEl);
        
        document.getElementById('modalNoticeLoading').classList.remove('d-none');
        document.getElementById('modalNoticeContentBox').classList.add('d-none');
        modal.show();

        try {
            const res = await fetch(`{{ url('notices') }}/${noticeId}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
                const n = data.notice;
                document.getElementById('modalNoticeTitle').textContent = n.title;
                document.getElementById('modalNoticeAuthor').textContent = n.author_name;
                document.getElementById('modalNoticeDepartment').textContent = n.author_department;
                document.getElementById('modalNoticePublishedAt').textContent = n.published_at;
                document.getElementById('modalNoticeValidUntil').textContent = n.valid_until;
                document.getElementById('modalNoticeViewsCount').textContent = n.views_count;
                document.getElementById('modalNoticeBody').innerHTML = n.content;

                // Importance badge
                const impBadge = document.getElementById('modalNoticeImportanceBadge');
                impBadge.className = `badge ${n.importance.class}`;
                impBadge.innerHTML = `<i class="bi ${n.importance.icon} me-1"></i> ${n.importance.label}`;

                // Category badge
                const catBadge = document.getElementById('modalNoticeCategoryBadge');
                catBadge.innerHTML = `<i class="bi ${n.category_icon} me-1"></i> ${n.category_name}`;

                // Featured image
                const imgContainer = document.getElementById('modalNoticeImageContainer');
                const img = document.getElementById('modalNoticeImage');
                if (n.image_url) {
                    img.src = n.image_url;
                    imgContainer.classList.remove('d-none');
                } else {
                    imgContainer.classList.add('d-none');
                }

                // Attachments
                const attCard = document.getElementById('modalNoticeAttachmentsCard');
                const attList = document.getElementById('modalNoticeAttachmentsList');
                if (n.attachments && n.attachments.length > 0) {
                    attCard.classList.remove('d-none');
                    let attHtml = '';
                    n.attachments.forEach(att => {
                        attHtml += `
                            <div class="d-flex align-items-center justify-content-between p-2 bg-white rounded border">
                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                    <i class="bi ${att.icon} fs-4"></i>
                                    <div>
                                        <div class="font-weight-bold text-truncate small" style="max-width: 380px;">${att.name}</div>
                                        <div class="text-muted" style="font-size: 0.68rem;">${att.extension} &bull; ${att.size}</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    ${att.is_image || att.is_pdf ? `
                                        <a href="${att.preview_url}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2 font-weight-bold" style="font-size: 0.72rem;">
                                            <i class="bi bi-eye"></i> Preview
                                        </a>
                                    ` : ''}
                                    <a href="${att.download_url}" class="btn btn-sm btn-primary py-1 px-2 font-weight-bold" style="font-size: 0.72rem;">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        `;
                    });
                    attList.innerHTML = attHtml;
                } else {
                    attCard.classList.add('d-none');
                }

                document.getElementById('modalNoticeLoading').classList.add('d-none');
                document.getElementById('modalNoticeContentBox').classList.remove('d-none');
            }
        } catch (err) {
            console.error('Erru load notice detail:', err);
            document.getElementById('modalNoticeLoading').classList.add('d-none');
            alert('Falla karrega detalle informasaun.');
        }
    }
</script>
@endsection
