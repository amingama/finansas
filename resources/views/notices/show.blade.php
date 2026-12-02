@extends('layouts.app')

@section('page_title', $notice->title)

@section('content')
<div class="container-fluid px-0" style="max-width: 900px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <a href="{{ route('notices.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Fila ba Quadro Informasaun
        </a>

        @if(auth()->user()->isAdmin())
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('notices.edit', $notice->id) }}" class="btn btn-outline-primary btn-sm px-3 font-weight-bold">
                <i class="bi bi-pencil me-1"></i> Edita
            </a>
            <form action="{{ route('notices.destroy', $notice->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Ita certu hakarak hamoos informasaun ne\'e?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm px-3 font-weight-bold">
                    <i class="bi bi-trash me-1"></i> Hamoos
                </button>
            </form>
        </div>
        @endif
    </div>

    @php $imp = $notice->getImportanceBadge(); @endphp

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white mb-4">
        <!-- Banner Image if present -->
        @if($notice->image_url)
            <img src="{{ $notice->image_url }}" alt="{{ $notice->title }}" class="img-fluid w-100" style="max-height: 380px; object-fit: cover;">
        @endif

        <div class="card-body p-4 p-md-5">
            <!-- Badges -->
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="badge bg-{{ $notice->category ? $notice->category->color : 'primary' }} bg-opacity-10 text-{{ $notice->category ? $notice->category->color : 'primary' }} border border-{{ $notice->category ? $notice->category->color : 'primary' }} border-opacity-25 rounded-pill px-3 py-1.5 font-weight-bold">
                    <i class="bi {{ $notice->category ? $notice->category->icon : 'bi-info-circle' }} me-1"></i>
                    {{ $notice->category ? $notice->category->name : 'Geral' }}
                </span>
                <span class="badge {{ $imp['class'] }} px-3 py-1.5 rounded-pill font-weight-bold">
                    <i class="bi {{ $imp['icon'] }} me-1"></i> {{ $imp['label'] }}
                </span>
                @if($notice->isNew())
                    <span class="badge bg-success text-white rounded-pill px-3 py-1.5 font-weight-bold">FOUN</span>
                @endif
                @if($notice->isExpired())
                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-1.5">
                        <i class="bi bi-calendar-x me-1"></i> Validade Remata Ona
                    </span>
                @endif
            </div>

            <!-- Title -->
            <h2 class="font-weight-bold text-dark mb-3" style="line-height: 1.35;">{{ $notice->title }}</h2>

            <!-- Metadata bar -->
            <div class="d-flex flex-wrap align-items-center gap-4 text-muted small pb-3 mb-4 border-bottom">
                <div><i class="bi bi-person-fill text-primary me-1"></i> <strong>{{ $notice->author_name }}</strong></div>
                <div><i class="bi bi-building text-secondary me-1"></i> {{ $notice->author_department ?: 'DGFO' }}</div>
                <div><i class="bi bi-calendar-event text-info me-1"></i> Publika: {{ $notice->published_at ? $notice->published_at->format('d/m/Y H:i') : $notice->created_at->format('d/m/Y H:i') }}</div>
                <div><i class="bi bi-hourglass-split text-warning me-1"></i> Validade: {{ $notice->valid_until ? $notice->valid_until->format('d/m/Y') : 'Sem Limite' }}</div>
                <div><i class="bi bi-eye text-muted me-1"></i> {{ $notice->views_count }} leetura</div>
            </div>

            <!-- Summary callout -->
            @if($notice->summary)
                <div class="alert alert-info border-start border-4 border-info py-3 px-4 mb-4 bg-light">
                    <div class="font-weight-bold text-dark mb-1 small text-uppercase letter-spacing-1">Resumu Anúnsiu:</div>
                    <div class="text-secondary small">{{ $notice->summary }}</div>
                </div>
            @endif

            <!-- Full Content -->
            <div class="text-dark mb-5" style="font-size: 1.05rem; line-height: 1.8; word-break: break-word;">
                {!! nl2br(e($notice->content)) !!}
            </div>

            <!-- Attachments -->
            @if($notice->attachments->isNotEmpty())
                <div class="card bg-light border-0 rounded-3 p-4">
                    <h5 class="font-weight-bold text-dark mb-3" style="font-size: 1rem;"><i class="bi bi-paperclip me-1 text-primary"></i> Dokumentu & Arkivu Aneksu ({{ $notice->attachments->count() }}):</h5>
                    <div class="d-flex flex-column gap-2">
                        @foreach($notice->attachments as $att)
                            <div class="d-flex align-items-center justify-content-between p-3 bg-white rounded-3 border shadow-sm">
                                <div class="d-flex align-items-center gap-3 overflow-hidden">
                                    <i class="bi {{ $att->getFileIcon() }} fs-2"></i>
                                    <div>
                                        <div class="font-weight-bold text-truncate" style="max-width: 450px;">{{ $att->file_name }}</div>
                                        <div class="text-muted small">{{ strtoupper($att->file_extension) }} &bull; {{ $att->formatted_size }} &bull; {{ $att->download_count }} downloads</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @if($att->isImage() || $att->isPdf())
                                        <a href="{{ $att->getPreviewUrl() }}" target="_blank" class="btn btn-sm btn-outline-secondary px-3 font-weight-bold">
                                            <i class="bi bi-eye me-1"></i> Preview
                                        </a>
                                    @endif
                                    <a href="{{ $att->getDownloadUrl() }}" class="btn btn-sm btn-primary px-3 font-weight-bold">
                                        <i class="bi bi-download me-1"></i> Download
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
