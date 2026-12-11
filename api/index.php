<?php

if (!is_dir('/tmp/storage/app/private')) {
    mkdir('/tmp/storage/app/private', 0755, true);
}

if (!is_dir('/tmp/storage/app/public')) {
    mkdir('/tmp/storage/app/public', 0755, true);
}

require __DIR__ . '/../public/index.php';