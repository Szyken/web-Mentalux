@php
    $popupType = null;
    $popupTitle = '';
    $popupMessage = '';
    $popupIcon = 'fas fa-shield-alt';

    if (session('access_restricted')) {
        $popupType = 'restricted';
        $popupTitle = 'Akses Dibatasi';
        $popupMessage = session('access_restricted');
        $popupIcon = 'fas fa-shield-alt';
    } elseif (session('page_not_found')) {
        $popupType = 'not_found';
        $popupTitle = 'Halaman Tidak Ditemukan';
        $popupMessage = session('page_not_found');
        $popupIcon = 'fas fa-map-signs';
    }
@endphp

@if($popupType)
<div id="accessRestrictedBackdrop" class="ar-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="arModalTitle">
    <div class="ar-modal-card">
        <button type="button" class="ar-close-btn" id="arCloseIcon" aria-label="Tutup">&times;</button>

        <div class="ar-icon-wrap {{ $popupType === 'not_found' ? 'ar-icon-notfound' : '' }}">
            <i class="{{ $popupIcon }}"></i>
        </div>

        <h5 id="arModalTitle" class="ar-title">{{ $popupTitle }}</h5>
        <p class="ar-message">{{ $popupMessage }}</p>

        <button type="button" class="ar-confirm-btn" id="arConfirmBtn">
            Mengerti
        </button>
    </div>
</div>

<style>
    .ar-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        animation: arFadeIn 0.2s ease-out;
    }

    .ar-modal-card {
        position: relative;
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem 1.75rem 1.75rem;
        text-align: center;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2);
        animation: arPopIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .ar-close-btn {
        position: absolute;
        top: 14px;
        right: 16px;
        border: none;
        background: transparent;
        font-size: 1.5rem;
        line-height: 1;
        color: #94a3b8;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .ar-close-btn:hover {
        color: #334155;
    }

    .ar-icon-wrap {
        width: 68px;
        height: 68px;
        margin: 0 auto 1.1rem;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(78, 115, 223, 0.14), rgba(34, 74, 190, 0.14));
        color: #4e73df;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }

    .ar-icon-notfound {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.16), rgba(217, 119, 6, 0.16));
        color: #d97706;
    }

    .ar-title {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
        font-size: 1.25rem;
    }

    .ar-message {
        color: #64748b;
        font-size: 0.94rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .ar-confirm-btn {
        border: none;
        border-radius: 999px;
        padding: 0.65rem 2.25rem;
        font-weight: 600;
        font-size: 0.92rem;
        color: #ffffff;
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        box-shadow: 0 6px 16px rgba(78, 115, 223, 0.3);
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .ar-confirm-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(78, 115, 223, 0.4);
    }

    @keyframes arFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes arPopIn {
        from { opacity: 0; transform: scale(0.92) translateY(8px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
</style>

<script>
    (function () {
        const backdrop = document.getElementById('accessRestrictedBackdrop');
        if (!backdrop) return;

        const closeModal = () => {
            backdrop.style.opacity = '0';
            backdrop.style.transition = 'opacity 0.18s ease';
            setTimeout(() => backdrop.remove(), 180);
        };

        document.getElementById('arConfirmBtn')?.addEventListener('click', closeModal);
        document.getElementById('arCloseIcon')?.addEventListener('click', closeModal);
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) closeModal();
        });
        document.addEventListener('keydown', function onKeyDown(e) {
            if (e.key === 'Escape') {
                closeModal();
                document.removeEventListener('keydown', onKeyDown);
            }
        });
    })();
</script>
@endif
