<div id="desktopModeGuard" class="desktop-mode-guard" style="display:none;">
    <div class="desktop-mode-guard-box">
        <i class="bi bi-laptop desktop-mode-guard-icon"></i>
        <h4>Buka Lewat Mode Desktop</h4>
        <p>
            Aplikasi ini belum mendukung tampilan mobile browser biasa.
            Silakan aktifkan <strong>"Situs Versi Desktop"</strong> / <strong>"Desktop Site"</strong>
            di menu browser kamu untuk melanjutkan.
        </p>
        <p class="desktop-mode-guard-hint">
            Biasanya ada di menu titik tiga (⋮) atau menu "aA" di address bar browser.
        </p>
    </div>
</div>

<style>
    .desktop-mode-guard {
        position: fixed;
        inset: 0;
        z-index: 999999;
        background: #07132b;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .desktop-mode-guard-box {
        max-width: 380px;
        text-align: center;
        color: #fff;
    }

    .desktop-mode-guard-icon {
        font-size: 48px;
        color: #42c8ff;
        margin-bottom: 16px;
        display: block;
    }

    .desktop-mode-guard-box h4 {
        font-weight: 600;
        margin-bottom: 12px;
    }

    .desktop-mode-guard-box p {
        color: #9aa4bf;
        font-size: 14px;
        line-height: 1.6;
    }

    .desktop-mode-guard-hint {
        margin-top: 12px;
        font-size: 12px;
        color: #6b7488;
    }

    body.desktop-mode-blocked > *:not(.desktop-mode-guard) {
        display: none !important;
    }
</style>

<script>
    (function () {
        const DESKTOP_WIDTH_THRESHOLD = 992;

        function isMobileUserAgent() {
            return /Android|iPhone|iPad|iPod|Mobile|Windows Phone/i.test(navigator.userAgent);
        }

        function isDesktopModeRequested() {
            // Kalau device mobile tapi innerWidth udah selebar desktop,
            // berarti user sudah aktifkan "Request Desktop Site".
            return window.innerWidth >= DESKTOP_WIDTH_THRESHOLD;
        }

        function evaluateGuard() {
            const guard = document.getElementById('desktopModeGuard');
            if (!guard) return;

            const shouldBlock = isMobileUserAgent() && !isDesktopModeRequested();

            guard.style.display = shouldBlock ? 'flex' : 'none';
            document.body.classList.toggle('desktop-mode-blocked', shouldBlock);
        }

        document.addEventListener('DOMContentLoaded', evaluateGuard);
        window.addEventListener('resize', evaluateGuard);
        window.addEventListener('orientationchange', evaluateGuard);
    })();
</script>