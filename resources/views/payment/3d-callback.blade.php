<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ödeme Sonucu</title>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; margin: 24px; color: #111; }
        .muted { color: #666; font-size: 14px; }
    </style>
    <script>
        (function(){
            function notifyParent(){
                try {
                    var payload = {
                        source: 'garanti-3d',
                        success: {{ $success ? 'true' : 'false' }},
                        reservationId: {!! json_encode($reservationId) !!},
                        reservationUid: {!! json_encode($reservationUid) !!},
                        message: {!! json_encode($message ?? null) !!},
                        response: {!! json_encode($response ?? []) !!},
                        ctx: {!! json_encode($ctx ?? null) !!},
                        status: {!! json_encode($status ?? null) !!}
                    };
                    // Legacy payload for older listeners
                    var legacy = {
                        type: 'GARANTI_3D_RESULT',
                        success: payload.success,
                        reservationId: payload.reservationId,
                        reservationUid: payload.reservationUid,
                        message: payload.message
                    };
                    if (window.opener && !window.opener.closed) {
                        window.opener.postMessage(payload, '*');
                        window.opener.postMessage(legacy, '*');
                    } else if (window.parent && window.parent !== window) {
                        window.parent.postMessage(payload, '*');
                        window.parent.postMessage(legacy, '*');
                    }
                } catch (e) {}
            }
            window.addEventListener('load', function(){
                notifyParent();
                setTimeout(function(){ try { window.close(); } catch (e) {} }, 100);
            });
        })();
    </script>
    <noscript>
        <meta http-equiv="refresh" content="3">
    </noscript>
    </head>
<body>
    <h3>{{ $success ? 'Ödeme sonucu işleniyor' : 'Ödeme başarısız görünüyor' }}</h3>
    @if(!empty($message))
        <p class="muted">{{ $message }}</p>
    @endif
    <p class="muted">Bu pencere otomatik kapanacaktır. Kapanmazsa kapatabilirsiniz.</p>
</body>
</html>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D Secure</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#0b1220;color:#e5e7eb}
        .card{background:#111827;border-radius:12px;max-width:520px;width:92%;padding:28px;box-shadow:0 10px 30px rgba(0,0,0,.35);text-align:center}
        .title{font-size:20px;margin:8px 0 4px}
        .desc{font-size:14px;color:#9ca3af;margin:0 0 20px}
        .row{display:flex;gap:8px;justify-content:center;flex-wrap:wrap}
        .btn{display:inline-block;padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:600}
        .primary{background:#2563eb;color:#fff}
        .ghost{background:#1f2937;color:#cbd5e1}
        .ok{color:#34d399}
        .fail{color:#f87171}
    </style>
    <script>
        window.addEventListener('load', function(){
            try {
                if (window.opener && !window.opener.closed) {
                    window.opener.postMessage({
                        type: 'GARANTI_3D_RESULT',
                        success: {!! json_encode($success) !!},
                        response: {!! json_encode($response) !!},
                        reservationId: {!! json_encode($reservationId) !!},
                        reservationUid: {!! json_encode($reservationUid) !!},
                        message: {!! json_encode($message ?? null) !!}
                    }, '*');
                }
            } catch (e) {}
            // Eğer popup ise kısa süre sonra kapat
            setTimeout(function(){ try{ window.close(); }catch(e){} }, 800);
        });
        // Mevcut sekmede açıldıysa tercihli yönlendirme
        (function(){
            try {
                var isPopup = !!(window.opener && !window.opener.closed);
                if (isPopup) return;
                var success = {!! json_encode($success) !!};
                var resId = {!! json_encode($reservationId) !!};
                if (success && resId) {
                    // Başarılı: voucher indirme linkine yumuşak yönlendirme (3sn sonra)
                    setTimeout(function(){ window.location.href = '/reservations/' + resId + '/voucher'; }, 3000);
                }
            } catch(e) {}
        })();
    </script>
</head>
<body>
    <div class="card">
        <div class="title {{ $success ? 'ok' : 'fail' }}">{{ $success ? 'Ödeme Doğrulandı' : 'Ödeme Doğrulaması Başarısız' }}</div>
        <p class="desc">
            @if($success)
                Rezervasyonunuz onaylandı. Az sonra voucher indirmeniz için yönlendirileceksiniz.
            @else
                {{ $message ?? 'İşlem tamamlanamadı. Lütfen kart bilgilerinizi kontrol ederek tekrar deneyin.' }}
            @endif
        </p>
        <div class="row">
            @if($success && $reservationId)
                <a class="btn primary" href="{{ route('reservations.voucher', ['id' => $reservationId]) }}">Voucher İndir (PDF)</a>
            @endif
            <a class="btn ghost" href="/">Ana Sayfaya Dön</a>
        </div>
    </div>
</body>
</html>


