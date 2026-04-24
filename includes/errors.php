<?php
function sendJSONResponse($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $data));
    exit();
}

// Error handler to return JSON for API requests
function apiErrorHandler($errno, $errstr, $errfile, $errline) {
    if (strpos($_SERVER['REQUEST_URI'], '/api/') !== false) {
        sendJSONResponse(false, "Internal Server Error: $errstr");
    }
    return false; // Let standard PHP error handler continue
}

set_error_handler("apiErrorHandler");
?>
