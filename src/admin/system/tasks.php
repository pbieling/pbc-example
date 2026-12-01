<?php
require_once __DIR__ . '/cli-cron.config.php';
$cmd = PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/tasks-worker.php');

$process = proc_open($cmd, [], $pipes);

if (!is_resource($process)) {
    log_task_error("Worker could not be started.");
    exit(1);
}

$timeout = 30;
$start = time();

while (true) {
    $status = proc_get_status($process);

    if (!$status['running']) {
        // Child has finished.
        proc_close($process);

        break;
    }

    if (time() - $start >= $timeout) {
        $msg = "Timeout –The worker is taking too long.";
        log_task_error($msg);

        proc_terminate($process);
        proc_close($process);

        if (file_exists(LOCK_FILE)) {
            unlink(LOCK_FILE);
        }

        break;
    }

    sleep(1);
}