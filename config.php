<?php
// File cấu hình kết nối MySQL (InfinityFree / Localhost).
// Khi deploy bằng GitHub Actions, workflow sẽ tự động ghi đè file này bằng GitHub Secrets:
// DB_HOST, DB_NAME, DB_USER, DB_PASS.
return [
    'host' => getenv('DB_HOST') ?: '',
    'name' => getenv('DB_NAME') ?: '',
    'user' => getenv('DB_USER') ?: '',
    'pass' => getenv('DB_PASS') ?: '',
];
