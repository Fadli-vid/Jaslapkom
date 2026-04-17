function showLogoutNotif(message, onYes) {
    let notifId = 'custom-logout-notif';
    $('#' + notifId).remove();
    let notif = $(`
        <div id="${notifId}" style="position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:9999;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.25);">
            <div style="background:#fff;padding:32px 28px 24px 28px;border-radius:14px;box-shadow:0 8px 32px rgba(0,0,0,0.18);min-width:320px;max-width:95vw;text-align:center;position:relative;">
                <div style="font-size:20px;font-weight:600;color:#007bff;margin-bottom:16px;">
                    <i class="glyphicon glyphicon-log-out" style="font-size:22px;margin-right:8px;"></i>Konfirmasi Logout
                </div>
                <div style="font-size:16px;color:#333;margin-bottom:24px;">
                    ${message}
                </div>
                <div>
                    <button type="button" class="btn btn-primary" id="logout-yes" style="min-width:80px;margin-right:12px;">Ya</button>
                    <button type="button" class="btn btn-outline-secondary" id="logout-no" style="min-width:80px;background:#f8f9fa;border:1px solid #ccc;">Tidak</button>
                </div>
            </div>
        </div>
    `);
    $('body').append(notif);

    $('#logout-yes').on('click', function() {
        $('#' + notifId).fadeOut(200, function() { $(this).remove(); });
        if (typeof onYes === 'function') onYes();
    });
    $('#logout-no').on('click', function() {
        $('#' + notifId).fadeOut(200, function() { $(this).remove(); });
    });
}
