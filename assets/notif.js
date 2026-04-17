function showNotif(message, type = 'success', duration = 2000) {
    // type: 'success', 'danger', 'warning', 'info'
    let notifId = 'custom-notif-card';
    // Hapus notif lama jika ada
    $('#' + notifId).remove();
    // Buat elemen notifikasi
    let notif = $(`
        <div id="${notifId}" style="position:fixed;top:30px;left:50%;transform:translateX(-50%);z-index:9999;min-width:300px;max-width:90%;">
            <div class="alert alert-${type} alert-dismissible fade in shadow" role="alert" style="font-size:16px;box-shadow:0 4px 16px rgba(0,0,0,0.15);border-radius:8px;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
                <strong>${message}</strong>
            </div>
        </div>
    `);
    $('body').append(notif);
    setTimeout(function() {
        $('#' + notifId).fadeOut(400, function() { $(this).remove(); });
    }, duration);
}
