@extends('layouts.app')

@section('page_title', 'HADIA INFORMASAUN - QUADRO DIGITAL')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('notices.index') }}">Quadro Informasaun</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Hadia Informasaun</li>
                </ol>
            </nav>
            <h4 class="font-weight-bold text-dark mb-0">Hadia / Atualiza Informasaun</h4>
        </div>
        <a href="{{ route('notices.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Fila ba Lista
        </a>
    </div>

    <form action="{{ route('notices.update', $notice->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <!-- Left Main Column -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="bi bi-file-earmark-text me-2 text-primary"></i> Informasaun Prinsipál</h6>
                    </div>
                    <div class="card-body p-4">
                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label font-weight-bold small text-dark">
                                Títulu Informasaun / Anúnsiu <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $notice->title) }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Summary -->
                        <div class="mb-3">
                            <label for="summary" class="form-label font-weight-bold small text-dark">
                                Resumu badak (Abstract / Summary)
                            </label>
                            <textarea class="form-control @error('summary') is-invalid @enderror" id="summary" name="summary" rows="2">{{ old('summary', $notice->summary) }}</textarea>
                            @error('summary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Full Content -->
                        <div class="mb-3">
                            <label for="content" class="form-label font-weight-bold small text-dark">
                                Konteúdu Kompletu Anúnsiu <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="10" required>{{ old('content', $notice->content) }}</textarea>
                            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- Existing & New Attachments -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="bi bi-paperclip me-2 text-primary"></i> Anexu Dokumentu & Arkivu</h6>
                    </div>
                    <div class="card-body p-4">
                        @if($notice->attachments->isNotEmpty())
                            <div class="mb-3">
                                <label class="form-label font-weight-bold small text-dark">Arkivu Ne'ebé Iha Ona:</label>
                                <div class="d-flex flex-column gap-2">
                                    @foreach($notice->attachments as $att)
                                        <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded border">
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="bi {{ $att->getFileIcon() }} fs-4"></i>
                                                <div>
                                                    <div class="font-weight-bold small">{{ $att->file_name }}</div>
                                                    <div class="text-muted" style="font-size: 0.68rem;">{{ $att->formatted_size }} &bull; {{ $att->download_count }} downloads</div>
                                                </div>
                                            </div>
                                            <a href="{{ $att->getDownloadUrl() }}" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 0.72rem;">
                                                <i class="bi bi-download"></i> Download
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label font-weight-bold small text-dark">Aumenta Dokumentu Foun (PDF, Word, Excel, PPT, ZIP)</label>
                            <input type="file" class="form-control" name="attachments[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.txt">
                            <div class="form-text" style="font-size: 0.72rem;">Tamanhu másimu kada arkivu mak <strong>10MB</strong>.</div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label font-weight-bold small text-dark">Troka Fotografia / Imajen Destaque</label>
                            @if($notice->image_url)
                                <div class="mb-2">
                                    <img src="{{ $notice->image_url }}" alt="Preview" class="rounded border shadow-sm" style="max-height: 120px; object-fit: cover;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar Column -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-navy text-white py-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
                        <h6 class="font-weight-bold mb-0 text-white"><i class="bi bi-send-check me-2"></i> Kontrolu Publikasaun</h6>
                    </div>
                    <div class="card-body p-4">
                        <!-- Status -->
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small text-dark">Status Publikasaun <span class="text-danger">*</span></label>
                            <select class="form-select" name="status">
                                <option value="published" {{ old('status', $notice->status) === 'published' ? 'selected' : '' }}>Publika Agora (Published)</option>
                                <option value="draft" {{ old('status', $notice->status) === 'draft' ? 'selected' : '' }}>Rai Rascunhu (Draft)</option>
                                <option value="archived" {{ old('status', $notice->status) === 'archived' ? 'selected' : '' }}>Arkivadu (Archived)</option>
                            </select>
                        </div>

                        <!-- Importance Level -->
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small text-dark">Nivel Importánsia <span class="text-danger">*</span></label>
                            <select class="form-select" name="importance">
                                <option value="normal" {{ old('importance', $notice->importance) === 'normal' ? 'selected' : '' }}>NORMAL (Informasaun Jerál)</option>
                                <option value="important" {{ old('importance', $notice->importance) === 'important' ? 'selected' : '' }}>IMPORTANTE (Presiza Atensaun)</option>
                                <option value="urgent" {{ old('importance', $notice->importance) === 'urgent' ? 'selected' : '' }}>URJENTE (Atensaun Lalais)</option>
                                <option value="critical" {{ old('importance', $notice->importance) === 'critical' ? 'selected' : '' }}>KRÍTIKU (Asaun Imediata)</option>
                            </select>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small text-dark">Kategoria Informasaun <span class="text-danger">*</span></label>
                            <select class="form-select" name="category_id" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $notice->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Pin to top -->
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_pinned" id="isPinnedCheck" value="1" {{ old('is_pinned', $notice->is_pinned) ? 'checked' : '' }}>
                            <label class="form-check-label font-weight-bold small text-dark cursor-pointer" for="isPinnedCheck">
                                <i class="bi bi-pin-angle-fill text-primary me-1"></i> Fixu iha Leten (Pin to Top)
                            </label>
                        </div>

                        <hr class="my-3">

                        <!-- Validity Range -->
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small text-dark">Data Hahú Validade</label>
                            <input type="date" class="form-control" name="valid_from" value="{{ old('valid_from', $notice->valid_from ? $notice->valid_from->format('Y-m-d') : '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-weight-bold small text-dark">Data Remata Validade</label>
                            <input type="date" class="form-control" name="valid_until" value="{{ old('valid_until', $notice->valid_until ? $notice->valid_until->format('Y-m-d') : '') }}">
                        </div>

                        <hr class="my-3">

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary font-weight-bold py-2 shadow-sm">
                                <i class="bi bi-check-circle me-1"></i> Atualiza Informasaun
                            </button>
                            <a href="{{ route('notices.index') }}" class="btn btn-outline-secondary btn-sm py-2">
                                Kansela
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Author Details Card -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="font-weight-bold mb-0 text-dark"><i class="bi bi-person-badge me-2 text-primary"></i> Dadus Autor Publikasaun</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small text-dark">Naran Autor <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="author_name" value="{{ old('author_name', $notice->author_name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small text-dark">Departamentu / Diresaun</label>
                            <input type="text" class="form-control" name="author_department" value="{{ old('author_department', $notice->author_department) }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label font-weight-bold small text-dark">Diresaun Instituisionál</label>
                            <select class="form-select" name="direction_id">
                                <option value="">-- Jerál / Instituisaun Tomak --</option>
                                @foreach($directions as $dir)
                                    <option value="{{ $dir->id }}" {{ old('direction_id', $notice->direction_id) == $dir->id ? 'selected' : '' }}>
                                        {{ $dir->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
