<?php

return [
    // Batas menit tiket "Menunggu" sebelum admin dapat notif. Tes: 1, produksi: ganti lewat .env
    'escalation_minutes' => (int) env('TICKET_ESCALATION_MINUTES', 1),
];