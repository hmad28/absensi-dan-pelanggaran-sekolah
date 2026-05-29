<?php

return [
    'default_admin_email' => env('DEFAULT_ADMIN_EMAIL', 'admin@cahayasunnah.local'),
    'backup_disk' => env('BACKUP_DISK', 'local'),
    'max_student_photo_kb' => 2048,
    'max_violation_evidence_kb' => 4096,
    'allowed_image_mimes' => ['jpg', 'jpeg', 'png', 'webp'],
    'school_timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
];
