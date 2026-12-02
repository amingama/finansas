@extends('layouts.app')

@section('page_title', 'MENSÁJEN INTERNU (SISTEMA KOMUNIKASAUN INTERNA)')

@section('styles')
<style>
    /* WhatsApp Web Style Container */
    .chat-app-card {
        height: calc(100vh - 140px);
        min-height: 580px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        display: flex;
    }

    /* Left Sidebar */
    .chat-sidebar {
        width: 380px;
        min-width: 320px;
        max-width: 420px;
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        background-color: #ffffff;
        height: 100%;
    }

    .chat-sidebar-header {
        background-color: #f0f2f5;
        padding: 10px 16px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chat-sidebar-tabs {
        background-color: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        overflow-x: auto;
        padding: 4px 8px;
        gap: 4px;
        scrollbar-width: none;
    }
    .chat-sidebar-tabs::-webkit-scrollbar { display: none; }

    .chat-tab-btn {
        border: none;
        background: transparent;
        padding: 6px 12px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.2s;
    }
    .chat-tab-btn:hover {
        background-color: #f1f5f9;
        color: #0f172a;
    }
    .chat-tab-btn.active {
        background-color: #1e3a8a;
        color: #ffffff;
    }
    .chat-tab-btn .badge {
        font-size: 0.68rem;
        padding: 2px 6px;
    }

    .chat-search-box {
        padding: 8px 14px;
        background-color: #ffffff;
        border-bottom: 1px solid #f1f5f9;
    }

    .chat-search-input {
        background-color: #f0f2f5;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 0.85rem;
        padding: 6px 12px 6px 36px;
    }
    .chat-search-input:focus {
        background-color: #ffffff;
        border-color: #2563eb;
        box-shadow: none;
    }

    .chat-list-container {
        flex: 1 1 auto;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #ffffff;
    }

    .chat-item {
        padding: 10px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        border-bottom: 1px solid #f8fafc;
        transition: background-color 0.15s ease;
        position: relative;
    }
    .chat-item:hover {
        background-color: #f8fafc;
    }
    .chat-item.active {
        background-color: #e2e8f0;
    }

    .chat-item-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        position: relative;
    }

    .chat-item-online-dot {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background-color: #22c55e;
        border: 2px solid #ffffff;
    }

    .chat-item-details {
        flex: 1 1 auto;
        min-width: 0;
    }

    .chat-item-name {
        font-size: 0.92rem;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chat-item-time {
        font-size: 0.72rem;
        font-weight: 400;
        color: #64748b;
    }

    .chat-item-snippet {
        font-size: 0.8rem;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 4px;
    }

    .chat-item-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }

    /* Right Chat Window */
    .chat-window {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        background-color: #efeae2;
        background-image: radial-gradient(#d1d7db 0.8px, transparent 0.8px);
        background-size: 24px 24px;
        position: relative;
        height: 100%;
        min-width: 0;
    }

    .chat-window-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        background-color: #f0f2f5;
        color: #64748b;
        text-align: center;
        padding: 30px;
    }

    .chat-window-header {
        background-color: #f0f2f5;
        padding: 10px 20px;
        border-bottom: 1px solid #d1d7db;
        display: flex;
        align-items: center;
        justify-content: space-between;
        z-index: 10;
        flex-shrink: 0;
    }

    .chat-body-scroll {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 18px 24px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    /* Message Bubbles */
    .msg-row {
        display: flex;
        flex-direction: column;
        max-width: 70%;
        margin-bottom: 2px;
        position: relative;
    }
    .msg-row.mine {
        align-self: flex-end;
    }
    .msg-row.theirs {
        align-self: flex-start;
    }

    .msg-bubble {
        padding: 8px 12px 6px;
        border-radius: 8px;
        position: relative;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.12);
        font-size: 0.88rem;
        word-wrap: break-word;
        line-height: 1.45;
    }

    .msg-bubble.mine {
        background-color: #d9fdd3;
        color: #111b21;
        border-top-right-radius: 2px;
    }

    .msg-bubble.theirs {
        background-color: #ffffff;
        color: #111b21;
        border-top-left-radius: 2px;
    }

    .msg-sender-title {
        font-size: 0.75rem;
        font-weight: 700;
        color: #0284c7;
        margin-bottom: 3px;
        cursor: pointer;
    }

    .msg-reply-box {
        background-color: rgba(0, 0, 0, 0.05);
        border-left: 3px solid #0284c7;
        padding: 4px 8px;
        border-radius: 4px;
        margin-bottom: 6px;
        font-size: 0.78rem;
    }

    .msg-meta {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
        font-size: 0.68rem;
        color: #667781;
        margin-top: 2px;
        float: right;
        margin-left: 10px;
    }

    .msg-ticks {
        font-size: 0.85rem;
        line-height: 1;
    }
    .msg-ticks.read {
        color: #53bdeb; /* Double Blue Ticks */
    }
    .msg-ticks.delivered, .msg-ticks.sent {
        color: #8696a0;
    }

    .msg-attachment-card {
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(0,0,0,0.08);
        border-radius: 6px;
        padding: 8px 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }

    .msg-image-preview {
        max-width: 280px;
        max-height: 240px;
        border-radius: 6px;
        object-fit: cover;
        cursor: pointer;
        display: block;
        margin-bottom: 4px;
    }

    /* Message Actions Hover Dropdown */
    .msg-actions-btn {
        position: absolute;
        top: 4px;
        right: 4px;
        opacity: 0;
        transition: opacity 0.15s ease;
        background: rgba(255, 255, 255, 0.85);
        border: none;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        color: #667781;
    }
    .msg-bubble:hover .msg-actions-btn {
        opacity: 1;
    }

    /* Reply preview above input bar */
    .reply-preview-bar {
        background-color: #f0f2f5;
        border-top: 1px solid #e2e8f0;
        padding: 8px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.82rem;
    }

    /* Input Bar */
    .chat-input-bar {
        background-color: #f0f2f5;
        padding: 8px 16px;
        border-top: 1px solid #d1d7db;
        display: flex;
        align-items: flex-end;
        gap: 10px;
        flex-shrink: 0;
    }

    .chat-textarea {
        background-color: #ffffff;
        border: 1px solid transparent;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 0.9rem;
        resize: none;
        max-height: 120px;
        line-height: 1.4;
    }
    .chat-textarea:focus {
        box-shadow: none;
        border-color: #2563eb;
    }

    .chat-send-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background-color: #00a884;
        color: #ffffff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.15s;
    }
    .chat-send-btn:hover {
        background-color: #008f6f;
        transform: scale(1.04);
    }

    /* System Notice */
    .msg-system {
        align-self: center;
        background: rgba(255, 255, 255, 0.9);
        box-shadow: 0 1px 2px rgba(0,0,0,0.06);
        padding: 4px 14px;
        border-radius: 6px;
        font-size: 0.75rem;
        color: #54656f;
        margin: 6px 0;
    }

    /* Upload Progress Toast */
    .upload-progress-box {
        position: absolute;
        bottom: 70px;
        left: 20px;
        right: 20px;
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        padding: 10px 14px;
        z-index: 100;
        display: none;
    }
</style>
@endsection

@section('content')
<div class="chat-app-card">
    <!-- ============================================== -->
    <!-- PARTE KARUK: SIDEBAR (CONVERSATIONS & CONTACTS)-->
    <!-- ============================================== -->
    <div class="chat-sidebar" id="chatSidebar">
        <!-- Sidebar Header: Profile & Actions -->
        <div class="chat-sidebar-header">
            <div class="d-flex align-items-center gap-2">
                <div class="position-relative">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle border border-2 border-primary" style="width: 40px; height: 40px; object-fit: cover;">
                    <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle" style="width: 10px; height: 10px;" title="Online"></span>
                </div>
                <div>
                    <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.85rem; max-width: 160px;">{{ $user->name }}</div>
                    <div class="text-muted" style="font-size: 0.7rem;">{{ $user->role ? $user->role->label : 'Utilizador' }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle p-2" title="Kria Grupu Foun" data-bs-toggle="modal" data-bs-target="#modalCreateGroup">
                    <i class="bi bi-people-fill"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary rounded-circle p-2" title="Chat Foun / Kontaktu Sira" data-bs-toggle="modal" data-bs-target="#modalNewChat">
                    <i class="bi bi-chat-plus-fill"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle p-2" title="Refresh Lista" onclick="loadConversations()">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
        </div>

        <!-- Sidebar Navigation Tabs -->
        <div class="chat-sidebar-tabs">
            <button class="chat-tab-btn active" data-tab="inbox" onclick="switchSidebarTab('inbox', this)">
                <i class="bi bi-inbox-fill"></i> Inbox
                <span class="badge bg-danger rounded-pill" id="tabInboxBadge" style="display: none;">0</span>
            </button>
            <button class="chat-tab-btn" data-tab="groups" onclick="switchSidebarTab('groups', this)">
                <i class="bi bi-people"></i> Grupu
            </button>
            <button class="chat-tab-btn" data-tab="archived" onclick="switchSidebarTab('archived', this)">
                <i class="bi bi-archive"></i> Arkivu
            </button>
        </div>

        <!-- Search Bar -->
        <div class="chat-search-box">
            <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                <input type="text" class="form-control chat-search-input" id="searchChatInput" placeholder="Buka konversasaun ka naran..." oninput="debounceSearchChats()">
            </div>
        </div>

        <!-- Conversation List -->
        <div class="chat-list-container" id="conversationList">
            <div class="text-center py-5 text-muted">
                <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                <div class="small">Karrega daudaun konversasaun sira...</div>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- PARTE LOOS: CHAT WINDOW                         -->
    <!-- ============================================== -->
    <div class="chat-window" id="chatWindow">
        <!-- Empty Placeholder when no conversation is selected -->
        <div class="chat-window-empty" id="chatEmptyState">
            <div class="bg-white p-4 rounded-circle shadow-sm mb-3 text-primary">
                <i class="bi bi-chat-quote-fill" style="font-size: 3rem;"></i>
            </div>
            <h5 class="font-weight-bold text-dark mb-1">MENSÁJEN INTERNU DGFO</h5>
            <p class="small text-muted mb-3" style="max-width: 360px;">
                Komunika ho seguru no instantâneu entre funsionáriu, Diresaun no Divizaun iha Ministériu do Interior.
            </p>
            <button type="button" class="btn btn-primary btn-sm px-3 rounded-pill shadow-sm font-weight-bold" data-bs-toggle="modal" data-bs-target="#modalNewChat">
                <i class="bi bi-chat-dots-fill me-1"></i> Hahú Konversasaun Foun
            </button>
            <div class="small text-muted mt-4">
                <i class="bi bi-shield-lock-fill me-1 text-success"></i> Komunikasaun interna protejidu &bull; Limite anexu 10MB
            </div>
        </div>

        <!-- Active Chat Pane (Hidden by default until conversation selected) -->
        <div class="d-none flex-column h-100" id="chatActivePane">
            <!-- Header -->
            <div class="chat-window-header">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary d-md-none" onclick="backToSidebarMobile()">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                    <div class="position-relative">
                        <img src="" alt="" id="chatHeaderAvatar" class="chat-item-avatar shadow-sm border">
                        <span class="chat-item-online-dot d-none" id="chatHeaderOnlineDot"></span>
                    </div>
                    <div>
                        <div class="font-weight-bold text-dark" id="chatHeaderTitle" style="font-size: 0.95rem;">-</div>
                        <div class="small text-muted" id="chatHeaderSubtitle" style="font-size: 0.72rem;">-</div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-light border rounded-circle p-2" title="Buka iha chat" onclick="toggleSearchInsideChat()">
                        <i class="bi bi-search"></i>
                    </button>
                    <div class="dropdown">
                        <button type="button" class="btn btn-sm btn-light border rounded-circle p-2" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border py-1">
                            <li><a class="dropdown-item py-2 small" href="#" onclick="showConversationInfo()"><i class="bi bi-info-circle me-2 text-primary"></i> Informasaun Chat</a></li>
                            <li><a class="dropdown-item py-2 small" href="#" onclick="scrollChatToBottom()"><i class="bi bi-arrow-down-circle me-2 text-secondary"></i> Tun ba Kraik</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Messages Body -->
            <div class="chat-body-scroll" id="chatMessagesContainer">
                <!-- Dynamically populated messages -->
            </div>

            <!-- Reply Preview Bar (Shows when user clicks Reply) -->
            <div class="reply-preview-bar d-none" id="replyPreviewBar">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <i class="bi bi-reply-fill text-primary fs-5"></i>
                    <div>
                        <div class="font-weight-bold text-primary small" id="replySenderName">-</div>
                        <div class="text-muted text-truncate small" id="replyBodyPreview" style="max-width: 450px;">-</div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-close" onclick="cancelReply()"></button>
            </div>

            <!-- Attachment Upload Progress Bar -->
            <div class="upload-progress-box" id="uploadProgressBox">
                <div class="d-flex align-items-center justify-content-between mb-1 small font-weight-bold">
                    <span id="uploadFileName">Haruka arkivu daudaun...</span>
                    <span id="uploadPercentage">0%</span>
                </div>
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" id="uploadProgressBar" style="width: 0%;"></div>
                </div>
            </div>

            <!-- Input Bar -->
            <div class="chat-input-bar">
                <!-- Attachment Dropdown -->
                <div class="dropup">
                    <button type="button" class="btn btn-light border rounded-circle p-2" data-bs-toggle="dropdown" title="Anexa Arkivu (Max 10MB)">
                        <i class="bi bi-paperclip fs-5 text-secondary"></i>
                    </button>
                    <ul class="dropdown-menu shadow-sm border py-2 mb-2">
                        <li>
                            <label class="dropdown-item py-2 small d-flex align-items-center gap-2 cursor-pointer m-0">
                                <i class="bi bi-file-earmark-text text-danger fs-5"></i>
                                <span>Dokumentu (PDF, Word, Excel, PPT, ZIP)</span>
                                <input type="file" id="fileInputDocument" class="d-none" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.7z,.txt" onchange="handleFileSelected(this)">
                            </label>
                        </li>
                        <li>
                            <label class="dropdown-item py-2 small d-flex align-items-center gap-2 cursor-pointer m-0">
                                <i class="bi bi-image text-success fs-5"></i>
                                <span>Fotografia / Imajen (JPG, PNG, WEBP)</span>
                                <input type="file" id="fileInputImage" class="d-none" accept="image/*" onchange="handleFileSelected(this)">
                            </label>
                        </li>
                    </ul>
                </div>

                <!-- Textarea -->
                <textarea class="form-control chat-textarea" id="messageInput" rows="1" placeholder="Hakerek mensajen..." onkeydown="handleInputKeydown(event)" oninput="handleTypingEvent()"></textarea>

                <!-- Send Button -->
                <button type="button" class="chat-send-btn" id="btnSendMessage" onclick="submitMessage()" title="Haruka Mensajen">
                    <i class="bi bi-send-fill fs-5"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL: KRIA GRUPU FOUN                          -->
<!-- ============================================== -->
<div class="modal fade" id="modalCreateGroup" tabindex="-1" aria-labelledby="modalCreateGroupLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-3">
            <div class="modal-header bg-navy text-white px-4 py-3" style="background: linear-gradient(135deg, #0f172a 0%, #0d9488 100%);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-white bg-opacity-20 p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-people-fill text-white fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0 text-white" id="modalCreateGroupLabel">Kria Grupu Komunikasaun Foun</h5>
                        <small class="text-white text-opacity-75" style="font-size: 0.72rem;">Grupu internu entre Diresaun, Divizaun, ka Funsionáriu</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formCreateGroup" onsubmit="submitCreateGroup(event)">
                @csrf
                <div class="modal-body px-4 py-3">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label font-weight-bold small">Naran Grupu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="groupTitleInput" required placeholder="Ez: Grupu Finansas Diresaun Geral">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label font-weight-bold small">Fotografia Grupu (Opsionál)</label>
                            <input type="file" class="form-control" name="avatar" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Deskrisaun Grupu (Opsionál)</label>
                            <textarea class="form-control" name="description" rows="2" placeholder="Ko'alia kona-ba objetivu grupu ida-ne'e..."></textarea>
                        </div>

                        <!-- Filter by Direction/Division -->
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Filtru Diresaun</label>
                            <select class="form-select" id="groupFilterDirection" onchange="filterGroupMembersList()">
                                <option value="">-- Hotu-hotu --</option>
                                @foreach($directions as $dir)
                                    <option value="{{ $dir->id }}">{{ $dir->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Buka Membru</label>
                            <input type="text" class="form-control" id="groupSearchMemberInput" placeholder="Buka naran funsionáriu..." oninput="filterGroupMembersList()">
                        </div>

                        <!-- Members Checklist -->
                        <div class="col-12">
                            <label class="form-label font-weight-bold small d-flex justify-content-between align-items-center">
                                <span>Hili Membru Grupu <span class="text-danger">*</span></span>
                                <span class="badge bg-primary" id="selectedMembersCount">0 hili ona</span>
                            </label>
                            <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;" id="groupMembersChecklist">
                                <div class="text-center py-3 text-muted small">Karrega lista funsionáriu...</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-2 border-top">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-success btn-sm px-4 font-weight-bold" id="btnSubmitGroup">
                        <i class="bi bi-check-circle me-1"></i> Kria Grupu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL: CHAT FOUN / LISTA KONTAKTU               -->
<!-- ============================================== -->
<div class="modal fade" id="modalNewChat" tabindex="-1" aria-labelledby="modalNewChatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0 rounded-3">
            <div class="modal-header bg-navy text-white px-4 py-3" style="background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-lines-fill fs-5"></i>
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0 text-white" id="modalNewChatLabel">Lista Funsionáriu & Kontaktu</h5>
                        <small class="text-white text-opacity-75" style="font-size: 0.72rem;">Hili funsionáriu hodi hahú mensajen diretu</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 border-bottom bg-light">
                    <input type="text" class="form-control form-control-sm" id="searchNewContactInput" placeholder="Buka tuir naran ka diresaun..." oninput="filterNewContacts()">
                </div>
                <div id="newChatContactsList" style="max-height: 380px; overflow-y: auto;">
                    <div class="text-center py-4 text-muted small">Karrega lista kontaktu...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL: FORWARD MENSAJEN                         -->
<!-- ============================================== -->
<div class="modal fade" id="modalForwardMessage" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title font-weight-bold mb-0"><i class="bi bi-forward me-2 text-primary"></i> Forward Mensajen Ba</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" id="forwardConversationsList" style="max-height: 350px; overflow-y: auto;">
                <!-- Populated via JS -->
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL: PREVIEW MEDIA (IMAJEN / PDF)             -->
<!-- ============================================== -->
<div class="modal fade" id="modalPreviewMedia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title font-weight-bold text-truncate" id="mediaPreviewTitle">Preview Arkivu</h6>
                <div class="d-flex align-items-center gap-2">
                    <a href="#" id="mediaDownloadBtn" class="btn btn-sm btn-outline-light" download>
                        <i class="bi bi-download me-1"></i> Download
                    </a>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-0 text-center bg-black d-flex align-items-center justify-content-center" style="min-height: 500px;" id="mediaPreviewContainer">
                <!-- Image or iframe injected here -->
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Global State
    let activeConversationId = null;
    let currentTab = 'inbox';
    let conversationsCache = [];
    let contactsCache = [];
    let replyingToMessageId = null;
    let lastKnownMessageId = 0;
    let syncIntervalId = null;
    let typingTimer = null;
    let isTypingSent = false;
    let selectedFileForUpload = null;

    document.addEventListener('DOMContentLoaded', function () {
        loadConversations();
        loadContacts();
        startRealtimeSync();

        // Auto-refresh contacts modal when opened
        const modalNewChat = document.getElementById('modalNewChat');
        if (modalNewChat) {
            modalNewChat.addEventListener('show.bs.modal', function () {
                renderNewChatContacts();
            });
        }

        // Auto-refresh group members modal when opened
        const modalCreateGroup = document.getElementById('modalCreateGroup');
        if (modalCreateGroup) {
            modalCreateGroup.addEventListener('show.bs.modal', function () {
                renderGroupMembersChecklist();
            });
        }
    });

    // 1. Load Conversations from Server
    async function loadConversations(callback) {
        try {
            const search = document.getElementById('searchChatInput')?.value || '';
            const res = await fetch(`{{ route('messages.conversations') }}?tab=${currentTab}&search=${encodeURIComponent(search)}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
                conversationsCache = data.conversations;
                renderConversationsList();
                updateUnreadBadges(data.total_unread);
                if (callback) callback();
            }
        } catch (err) {
            console.error('Erru load conversations:', err);
        }
    }

    // 2. Render Conversations in Sidebar
    function renderConversationsList() {
        const container = document.getElementById('conversationList');
        if (!container) return;

        if (conversationsCache.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-chat-square-dots fs-1 opacity-25"></i>
                    <div class="small mt-2 font-weight-bold">Seidauk iha konversasaun</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Hili funsionáriu ka kria grupu hodi hahú chat.</div>
                </div>
            `;
            return;
        }

        let html = '';
        conversationsCache.forEach(conv => {
            const isActive = conv.id == activeConversationId ? 'active' : '';
            const unreadBadge = conv.unread_count > 0 ? `<span class="badge bg-success rounded-pill">${conv.unread_count}</span>` : '';
            const pinnedIcon = conv.is_pinned ? `<i class="bi bi-pin-angle-fill text-primary ms-1" style="font-size: 0.75rem;"></i>` : '';
            const groupIcon = conv.is_group ? `<i class="bi bi-people-fill text-muted me-1"></i>` : '';

            let ticksHtml = '';
            if (conv.last_message && conv.last_message.status) {
                if (conv.last_message.status === 'read') {
                    ticksHtml = `<i class="bi bi-check-all msg-ticks read me-1"></i>`;
                } else if (conv.last_message.status === 'delivered') {
                    ticksHtml = `<i class="bi bi-check-all msg-ticks delivered me-1"></i>`;
                } else {
                    ticksHtml = `<i class="bi bi-check msg-ticks sent me-1"></i>`;
                }
            }

            const snippet = conv.last_message ? (conv.last_message.body || '📎 Arkivu') : 'Hahú ko\'alia...';
            const onlineDot = conv.is_online ? `<span class="chat-item-online-dot"></span>` : '';

            html += `
                <div class="chat-item ${isActive}" onclick="selectConversation(${conv.id})">
                    <div class="position-relative">
                        <img src="${conv.avatar}" alt="${conv.title}" class="chat-item-avatar shadow-sm border">
                        ${onlineDot}
                    </div>
                    <div class="chat-item-details">
                        <div class="chat-item-name">
                            <span class="text-truncate" style="max-width: 190px;">${groupIcon}${conv.title}${pinnedIcon}</span>
                            <span class="chat-item-time">${conv.last_message ? conv.last_message.date : ''}</span>
                        </div>
                        <div class="chat-item-snippet">
                            <span class="chat-item-text">${ticksHtml}${snippet}</span>
                            ${unreadBadge}
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    // 3. Switch Sidebar Tabs (Inbox, Groups, Archived)
    function switchSidebarTab(tabName, btnEl) {
        currentTab = tabName;
        document.querySelectorAll('.chat-tab-btn').forEach(btn => btn.classList.remove('active'));
        if (btnEl) btnEl.classList.add('active');
        loadConversations();
    }

    // Debounced search for chats
    let searchTimeout = null;
    function debounceSearchChats() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            loadConversations();
        }, 300);
    }

    // 4. Select and Open Conversation
    async function selectConversation(conversationId) {
        activeConversationId = conversationId;
        renderConversationsList(); // Update active highlight

        document.getElementById('chatEmptyState')?.classList.add('d-none');
        const activePane = document.getElementById('chatActivePane');
        activePane?.classList.remove('d-none');
        activePane?.classList.add('d-flex');

        try {
            const res = await fetch(`{{ url('messages/conversations') }}/${conversationId}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
                renderChatHeader(data.header);
                renderChatMessages(data.messages);
                cancelReply();
                scrollChatToBottom();
                if (data.messages.length > 0) {
                    lastKnownMessageId = data.messages[data.messages.length - 1].id;
                }
            }
        } catch (err) {
            console.error('Erru load chat messages:', err);
        }
    }

    // 5. Render Chat Header
    function renderChatHeader(header) {
        document.getElementById('chatHeaderAvatar').src = header.avatar;
        document.getElementById('chatHeaderTitle').textContent = header.title;
        document.getElementById('chatHeaderSubtitle').textContent = header.is_typing ? 'hakerek daudaun...' : (header.subtitle || (header.is_online ? 'Online' : 'Offline'));

        const onlineDot = document.getElementById('chatHeaderOnlineDot');
        if (onlineDot) {
            if (header.is_online) onlineDot.classList.remove('d-none');
            else onlineDot.classList.add('d-none');
        }
    }

    // 6. Render Messages in Chat Container
    function renderChatMessages(messages) {
        const container = document.getElementById('chatMessagesContainer');
        if (!container) return;

        if (messages.length === 0) {
            container.innerHTML = `
                <div class="msg-system">
                    <i class="bi bi-shield-check me-1 text-success"></i> Konversasaun ne'e seguru no encriptadu iha servidor.
                </div>
            `;
            return;
        }

        let html = '';
        let lastDate = null;

        messages.forEach(msg => {
            // Date Divider
            if (msg.date !== lastDate) {
                html += `<div class="msg-system">${msg.is_today ? 'Ohin' : msg.date}</div>`;
                lastDate = msg.date;
            }

            if (msg.type === 'system') {
                html += `<div class="msg-system">${msg.body}</div>`;
                return;
            }

            const rowClass = msg.is_mine ? 'mine' : 'theirs';
            const bubbleClass = msg.is_mine ? 'mine' : 'theirs';

            // Sender name (in group chat if not mine)
            let senderNameHtml = '';
            if (!msg.is_mine) {
                senderNameHtml = `<div class="msg-sender-title">${msg.sender_name}</div>`;
            }

            // Reply Box
            let replyBoxHtml = '';
            if (msg.parent) {
                replyBoxHtml = `
                    <div class="msg-reply-box">
                        <div class="font-weight-bold" style="font-size: 0.72rem; color: #0284c7;">${msg.parent.sender_name}</div>
                        <div class="text-truncate">${msg.parent.body}</div>
                    </div>
                `;
            }

            // Attachments
            let attachmentsHtml = '';
            if (msg.attachments && msg.attachments.length > 0) {
                msg.attachments.forEach(att => {
                    if (att.is_image) {
                        attachmentsHtml += `
                            <img src="${att.preview_url}" class="msg-image-preview" onclick="openMediaPreview('${att.preview_url}', '${att.file_name}', true)" alt="${att.file_name}">
                        `;
                    } else if (att.is_pdf) {
                        attachmentsHtml += `
                            <div class="msg-attachment-card">
                                <i class="bi ${att.icon} fs-3"></i>
                                <div class="overflow-hidden flex-grow-1">
                                    <div class="font-weight-bold text-truncate" style="font-size: 0.82rem;">${att.file_name}</div>
                                    <div class="text-muted" style="font-size: 0.68rem;">PDF &bull; ${att.file_size}</div>
                                </div>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-1" onclick="openMediaPreview('${att.preview_url}', '${att.file_name}', false)" title="Preview">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="${att.download_url}" class="btn btn-sm btn-primary py-0 px-1" title="Download">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </div>
                        `;
                    } else {
                        attachmentsHtml += `
                            <div class="msg-attachment-card">
                                <i class="bi ${att.icon} fs-3"></i>
                                <div class="overflow-hidden flex-grow-1">
                                    <div class="font-weight-bold text-truncate" style="font-size: 0.82rem;">${att.file_name}</div>
                                    <div class="text-muted" style="font-size: 0.68rem;">${att.file_extension.toUpperCase()} &bull; ${att.file_size}</div>
                                </div>
                                <a href="${att.download_url}" class="btn btn-sm btn-primary py-0 px-2" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        `;
                    }
                });
            }

            // Message text
            let bodyTextHtml = '';
            if (msg.body) {
                const isEdited = msg.is_edited ? '<span class="text-muted small ms-1" style="font-size: 0.65rem;">(editadu)</span>' : '';
                bodyTextHtml = `<span>${escapeHtml(msg.body)}</span>${isEdited}`;
            }

            // Read Ticks
            let ticksHtml = '';
            if (msg.is_mine) {
                if (msg.status === 'read') {
                    ticksHtml = `<i class="bi bi-check-all msg-ticks read"></i>`;
                } else if (msg.status === 'delivered') {
                    ticksHtml = `<i class="bi bi-check-all msg-ticks delivered"></i>`;
                } else {
                    ticksHtml = `<i class="bi bi-check msg-ticks sent"></i>`;
                }
            }

            // Starred icon
            const starIcon = msg.is_starred ? `<i class="bi bi-star-fill text-warning" style="font-size: 0.65rem;"></i>` : '';

            // Actions dropdown
            const actionsDropdown = `
                <div class="dropdown d-inline">
                    <button class="msg-actions-btn" data-bs-toggle="dropdown"><i class="bi bi-chevron-down"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border py-1" style="font-size: 0.78rem;">
                        <li><a class="dropdown-item py-1.5" href="#" onclick="replyToMessage(${msg.id}, '${escapeHtml(msg.sender_name)}', '${escapeHtml(msg.body || '')}')"><i class="bi bi-reply me-2 text-primary"></i> Responde (Reply)</a></li>
                        <li><a class="dropdown-item py-1.5" href="#" onclick="copyMessageText('${escapeHtml(msg.body || '')}')"><i class="bi bi-clipboard me-2 text-secondary"></i> Copy</a></li>
                        <li><a class="dropdown-item py-1.5" href="#" onclick="toggleStarMessage(${msg.id})"><i class="bi bi-star me-2 text-warning"></i> ${msg.is_starred ? 'Hasai Favoritu' : 'Favoritu'}</a></li>
                        ${msg.is_mine ? `<li><a class="dropdown-item py-1.5" href="#" onclick="promptEditMessage(${msg.id}, '${escapeHtml(msg.body || '')}')"><i class="bi bi-pencil me-2 text-info"></i> Edita</a></li>` : ''}
                        <li><a class="dropdown-item py-1.5 text-danger" href="#" onclick="confirmDeleteMessage(${msg.id})"><i class="bi bi-trash me-2"></i> Apaga</a></li>
                    </ul>
                </div>
            `;

            html += `
                <div class="msg-row ${rowClass}" id="msgRow_${msg.id}">
                    <div class="msg-bubble ${bubbleClass}">
                        ${actionsDropdown}
                        ${senderNameHtml}
                        ${replyBoxHtml}
                        ${attachmentsHtml}
                        ${bodyTextHtml}
                        <div class="msg-meta">
                            ${starIcon}
                            <span>${msg.time}</span>
                            ${ticksHtml}
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    // 7. Scroll Chat Window to bottom smoothly
    function scrollChatToBottom() {
        const container = document.getElementById('chatMessagesContainer');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    // 8. Submit Message (Instant optimistic sending)
    async function submitMessage() {
        const input = document.getElementById('messageInput');
        const body = input?.value.trim() || '';

        if (!body && !selectedFileForUpload) {
            return;
        }

        if (!activeConversationId) {
            alert('Favor hili uluk konversasaun.');
            return;
        }

        const formData = new FormData();
        if (body) formData.append('body', body);
        if (replyingToMessageId) formData.append('parent_id', replyingToMessageId);
        if (selectedFileForUpload) formData.append('attachment', selectedFileForUpload);
        formData.append('_token', window.csrfToken);

        // Clear input bar immediately for responsiveness
        input.value = '';
        input.style.height = 'auto';
        cancelReply();

        // Handle upload progress bar
        const progressBox = document.getElementById('uploadProgressBox');
        const progressBar = document.getElementById('uploadProgressBar');
        const progressPercent = document.getElementById('uploadPercentage');
        const progressFileName = document.getElementById('uploadFileName');

        if (selectedFileForUpload && progressBox) {
            progressFileName.textContent = selectedFileForUpload.name;
            progressBox.style.display = 'block';
            progressBar.style.width = '10%';
            progressPercent.textContent = '10%';
        }

        try {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', `{{ url('messages/conversations') }}/${activeConversationId}/send`);
            xhr.setRequestHeader('X-CSRF-TOKEN', window.csrfToken);
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.upload.onprogress = function (e) {
                if (e.lengthComputable && progressBar) {
                    const pct = Math.round((e.loaded / e.total) * 95);
                    progressBar.style.width = pct + '%';
                    progressPercent.textContent = pct + '%';
                }
            };

            xhr.onload = function () {
                if (progressBox) progressBox.style.display = 'none';
                selectedFileForUpload = null;

                if (xhr.status === 200) {
                    const res = JSON.parse(xhr.responseText);
                    if (res.success) {
                        appendSingleMessage(res.message);
                        scrollChatToBottom();
                        lastKnownMessageId = Math.max(lastKnownMessageId, res.message.id);
                        loadConversations(); // refresh snippet
                    }
                } else {
                    const err = JSON.parse(xhr.responseText);
                    alert(err.message || 'Falla haruka mensajen.');
                }
            };

            xhr.onerror = function () {
                if (progressBox) progressBox.style.display = 'none';
                selectedFileForUpload = null;
                alert('Erru rede / koneksaun servidor.');
            };

            xhr.send(formData);
        } catch (err) {
            console.error('Erru send message:', err);
        }
    }

    // Append single new message to container
    function appendSingleMessage(msg) {
        const container = document.getElementById('chatMessagesContainer');
        if (!container) return;

        // Create temporary dummy element
        const temp = document.createElement('div');
        temp.innerHTML = `
            <div class="msg-row mine" id="msgRow_${msg.id}">
                <div class="msg-bubble mine">
                    ${msg.parent ? `
                        <div class="msg-reply-box">
                            <div class="font-weight-bold" style="font-size: 0.72rem; color: #0284c7;">${msg.parent.sender_name}</div>
                            <div class="text-truncate">${msg.parent.body}</div>
                        </div>
                    ` : ''}
                    ${msg.attachments && msg.attachments.length > 0 ? msg.attachments.map(att => `
                        ${att.is_image ? `<img src="${att.preview_url}" class="msg-image-preview" onclick="openMediaPreview('${att.preview_url}', '${att.file_name}', true)">` : `
                            <div class="msg-attachment-card">
                                <i class="bi ${att.icon} fs-3"></i>
                                <div class="overflow-hidden flex-grow-1">
                                    <div class="font-weight-bold text-truncate" style="font-size: 0.82rem;">${att.file_name}</div>
                                    <div class="text-muted" style="font-size: 0.68rem;">${att.file_size}</div>
                                </div>
                                <a href="${att.download_url}" class="btn btn-sm btn-primary py-0 px-2"><i class="bi bi-download"></i></a>
                            </div>
                        `}
                    `).join('') : ''}
                    ${msg.body ? `<span>${escapeHtml(msg.body)}</span>` : ''}
                    <div class="msg-meta">
                        <span>${msg.time}</span>
                        <i class="bi bi-check msg-ticks sent"></i>
                    </div>
                </div>
            </div>
        `;

        container.appendChild(temp.firstElementChild);
    }

    // Handle Enter key for fast send (Shift+Enter for newline)
    function handleInputKeydown(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            submitMessage();
        }
    }

    // Typing Heartbeat
    function handleTypingEvent() {
        if (!activeConversationId) return;

        if (!isTypingSent) {
            isTypingSent = true;
            fetch(`{{ route('messages.heartbeat') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ conversation_id: activeConversationId, is_typing: true })
            });
        }

        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            isTypingSent = false;
            fetch(`{{ route('messages.heartbeat') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ conversation_id: activeConversationId, is_typing: false })
            });
        }, 3000);
    }

    // 9. File Attachment handler
    function handleFileSelected(inputEl) {
        if (!inputEl.files || inputEl.files.length === 0) return;

        const file = inputEl.files[0];
        // Enforce 10MB limit strictly on client side
        if (file.size > 10 * 1024 * 1024) {
            alert('Tamanhu arkivu liu 10MB! Favor hili arkivu ki\'ik liu 10MB.');
            inputEl.value = '';
            return;
        }

        selectedFileForUpload = file;
        const msgInput = document.getElementById('messageInput');
        if (msgInput && !msgInput.value) {
            msgInput.placeholder = `📎 Arkivu hili ona: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB). Hakerek komentáriu ka klik Haruka...`;
        }
    }

    // 10. Reply to message
    function replyToMessage(msgId, senderName, body) {
        replyingToMessageId = msgId;
        const bar = document.getElementById('replyPreviewBar');
        if (bar) {
            document.getElementById('replySenderName').textContent = senderName;
            document.getElementById('replyBodyPreview').textContent = body || '📎 Arkivu anexu';
            bar.classList.remove('d-none');
        }
        document.getElementById('messageInput')?.focus();
    }

    function cancelReply() {
        replyingToMessageId = null;
        document.getElementById('replyPreviewBar')?.classList.add('d-none');
    }

    // 11. Copy message
    function copyMessageText(text) {
        if (!text) return;
        navigator.clipboard.writeText(text).then(() => {
            alert('Mensajen konsege copy!');
        });
    }

    // 12. Star message
    async function toggleStarMessage(msgId) {
        try {
            const res = await fetch(`{{ url('messages/messages') }}/${msgId}/star`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (data.success) {
                selectConversation(activeConversationId);
            }
        } catch (err) {
            console.error('Erru star message:', err);
        }
    }

    // 13. Edit message
    function promptEditMessage(msgId, oldBody) {
        const newBody = prompt('Hadia / Edita Ita-nia mensajen:', oldBody);
        if (newBody !== null && newBody.trim() !== '') {
            fetch(`{{ url('messages/messages') }}/${msgId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ body: newBody.trim() })
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    selectConversation(activeConversationId);
                } else {
                    alert(data.message || 'Falla edita.');
                }
            });
        }
    }

    // 14. Delete message
    function confirmDeleteMessage(msgId) {
        if (confirm('Ita certu hakarak apaga mensajen ne\'e?')) {
            fetch(`{{ url('messages/messages') }}/${msgId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    selectConversation(activeConversationId);
                    loadConversations();
                } else {
                    alert(data.message || 'Falla apaga.');
                }
            });
        }
    }

    // 15. Real-time Polling / Synchronization (Polls every 3 seconds)
    function startRealtimeSync() {
        if (syncIntervalId) clearInterval(syncIntervalId);

        syncIntervalId = setInterval(async () => {
            try {
                const res = await fetch(`{{ route('messages.sync') }}?active_conversation_id=${activeConversationId || 0}&last_message_id=${lastKnownMessageId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    // Update global badges
                    updateUnreadBadges(data.total_unread);

                    // If new messages arrived in active conversation
                    if (data.new_messages && data.new_messages.length > 0) {
                        data.new_messages.forEach(msg => {
                            if (!document.getElementById(`msgRow_${msg.id}`)) {
                                appendSingleMessage(msg);
                                lastKnownMessageId = Math.max(lastKnownMessageId, msg.id);
                            }
                        });
                        scrollChatToBottom();
                        loadConversations(); // update snippet
                    }

                    // Update typing indicator
                    const subtitleEl = document.getElementById('chatHeaderSubtitle');
                    if (subtitleEl && activeConversationId) {
                        subtitleEl.textContent = data.is_typing ? 'hakerek daudaun...' : (data.status_text || 'Online');
                    }
                }
            } catch (e) {
                // Ignore transient network hiccups
            }
        }, 3000);
    }

    // 16. Update unread badges across DOM
    function updateUnreadBadges(count) {
        const badges = document.querySelectorAll('.global-unread-badge');
        badges.forEach(b => {
            if (count > 0) {
                b.textContent = count;
                b.classList.remove('d-none');
            } else {
                b.textContent = '';
                b.classList.add('d-none');
            }
        });

        const inboxBadge = document.getElementById('tabInboxBadge');
        if (inboxBadge) {
            if (count > 0) {
                inboxBadge.textContent = count;
                inboxBadge.style.display = 'inline-block';
            } else {
                inboxBadge.style.display = 'none';
            }
        }
    }

    // 17. Load Contacts for Direct Chat & Group Creation
    async function loadContacts() {
        try {
            const res = await fetch(`{{ route('messages.contacts') }}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
                contactsCache = data.contacts;
            }
        } catch (e) {
            console.error('Erru load contacts:', e);
        }
    }

    // Render Contacts Modal
    function renderNewChatContacts() {
        const container = document.getElementById('newChatContactsList');
        if (!container) return;

        if (contactsCache.length === 0) {
            container.innerHTML = `<div class="text-center py-4 text-muted small">La iha funsionáriu seluk.</div>`;
            return;
        }

        const filter = document.getElementById('searchNewContactInput')?.value.toLowerCase() || '';

        let html = '';
        contactsCache.forEach(c => {
            if (filter && !c.name.toLowerCase().includes(filter) && !c.direction.toLowerCase().includes(filter)) {
                return;
            }

            const onlineBadge = c.is_online ? '<span class="badge bg-success" style="font-size: 0.65rem;">Online</span>' : '<span class="text-muted" style="font-size: 0.68rem;">Offline</span>';

            html += `
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom hover-bg-light cursor-pointer" onclick="startDirectChatWith(${c.id})">
                    <div class="d-flex align-items-center gap-2">
                        <img src="${c.avatar}" class="rounded-circle border" style="width: 40px; height: 40px; object-fit: cover;">
                        <div>
                            <div class="font-weight-bold text-dark" style="font-size: 0.88rem;">${c.name}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">${c.direction} &bull; ${c.role}</div>
                        </div>
                    </div>
                    <div>${onlineBadge}</div>
                </div>
            `;
        });

        container.innerHTML = html || `<div class="text-center py-4 text-muted small">La hetan kontaktu tuir peskiza.</div>`;
    }

    function filterNewContacts() {
        renderNewChatContacts();
    }

    // Start 1-on-1 direct chat
    async function startDirectChatWith(userId) {
        try {
            const res = await fetch(`{{ route('messages.direct') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ user_id: userId })
            });
            const data = await res.json();
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('modalNewChat'))?.hide();
                loadConversations(() => {
                    selectConversation(data.conversation_id);
                });
            } else {
                alert(data.message || 'Falla hahú chat.');
            }
        } catch (e) {
            console.error('Erru start direct:', e);
        }
    }

    // Render Group members checklist
    function renderGroupMembersChecklist() {
        const container = document.getElementById('groupMembersChecklist');
        if (!container) return;

        const dirFilter = document.getElementById('groupFilterDirection')?.value || '';
        const searchFilter = document.getElementById('groupSearchMemberInput')?.value.toLowerCase() || '';

        let html = '';
        contactsCache.forEach(c => {
            if (searchFilter && !c.name.toLowerCase().includes(searchFilter) && !c.direction.toLowerCase().includes(searchFilter)) {
                return;
            }

            html += `
                <div class="form-check py-1.5 px-3 border-bottom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <input class="form-check-input group-member-checkbox" type="checkbox" name="member_ids[]" value="${c.id}" id="chkUser_${c.id}" onchange="updateSelectedMembersCount()">
                        <label class="form-check-label font-weight-bold small text-dark cursor-pointer ms-1 mb-0" for="chkUser_${c.id}">
                            ${c.name}
                        </label>
                    </div>
                    <span class="text-muted" style="font-size: 0.7rem;">${c.direction}</span>
                </div>
            `;
        });

        container.innerHTML = html || `<div class="text-center py-3 text-muted small">La hetan membru.</div>`;
    }

    function filterGroupMembersList() {
        renderGroupMembersChecklist();
    }

    function updateSelectedMembersCount() {
        const checked = document.querySelectorAll('.group-member-checkbox:checked').length;
        document.getElementById('selectedMembersCount').textContent = `${checked} hili ona`;
    }

    // Submit Create Group
    async function submitCreateGroup(e) {
        e.preventDefault();
        const form = document.getElementById('formCreateGroup');
        const checked = document.querySelectorAll('.group-member-checkbox:checked');

        if (checked.length === 0) {
            alert('Favor hili pelumenus membru 1 hodi kria grupu.');
            return;
        }

        const formData = new FormData(form);
        const btn = document.getElementById('btnSubmitGroup');
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span> Kria daudaun...`;

        try {
            const res = await fetch(`{{ route('messages.groups.store') }}`, {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: formData
            });
            const data = await res.json();
            btn.disabled = false;
            btn.innerHTML = `<i class="bi bi-check-circle me-1"></i> Kria Grupu`;

            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('modalCreateGroup'))?.hide();
                form.reset();
                loadConversations(() => {
                    selectConversation(data.conversation_id);
                });
            } else {
                alert(data.message || 'Falla kria grupu.');
            }
        } catch (err) {
            btn.disabled = false;
            btn.innerHTML = `<i class="bi bi-check-circle me-1"></i> Kria Grupu`;
            alert('Erru servidor.');
        }
    }

    // Media Preview modal (Images and PDFs)
    function openMediaPreview(url, title, isImage) {
        document.getElementById('mediaPreviewTitle').textContent = title;
        document.getElementById('mediaDownloadBtn').href = url;

        const container = document.getElementById('mediaPreviewContainer');
        if (isImage) {
            container.innerHTML = `<img src="${url}" style="max-width: 95%; max-height: 80vh; object-fit: contain;">`;
        } else {
            container.innerHTML = `<iframe src="${url}" style="width: 100%; height: 75vh; border: none;"></iframe>`;
        }

        new bootstrap.Modal(document.getElementById('modalPreviewMedia')).show();
    }

    // Mobile back to sidebar
    function backToSidebarMobile() {
        document.getElementById('chatEmptyState')?.classList.remove('d-none');
        document.getElementById('chatActivePane')?.classList.add('d-none');
        activeConversationId = null;
        renderConversationsList();
    }

    // Helper: Escape HTML
    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }
</script>
@endsection
