<?php

require_once __DIR__ . '/db.php';

session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}


// Safely display information

function e($value) {

    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );

}


// Retrieve POST information

function post($name) {

    return isset($_POST[$name])
        && is_string($_POST[$name])
        ? trim($_POST[$name])
        : '';

}


// Retrieve GET information

function get_value($name) {

    return isset($_GET[$name])
        && is_string($_GET[$name])
        ? trim($_GET[$name])
        : '';

}


// Check request method

function is_post() {

    return $_SERVER['REQUEST_METHOD'] === 'POST';

}


// Generate a security token field

function csrf_field() {

    echo '<input type="hidden" name="csrf" value="'
        . e($_SESSION['csrf']) . '">';

}


// Validate the security token

function check_csrf() {

    if (!hash_equals($_SESSION['csrf'], post('csrf'))) {

        http_response_code(403);

        exit('Invalid form token.');

    }

}


// Redirect a user

function go($url) {

    header('Location: ' . $url);

    exit;

}


// Check whether user is logged in

function logged_in() {

    return isset($_SESSION['user_id']);

}


// Protect customer pages

function require_login($login = 'login.php') {

    if (!logged_in()) {

        go($login);

    }

}


// Protect administrator pages

function require_admin() {

    require_login('../login.php');

    if (($_SESSION['role'] ?? '') !== 'admin') {

        http_response_code(403);

        exit('Administrator access required.');

    }

}


// Display validation errors

function errors($items) {

    foreach ($items as $item) {

        echo '<p class="error">' . e($item) . '</p>';

    }

}


// Execute a prepared statement

function query($sql, $types = '', ...$args) {

    global $db;

    $stmt = mysqli_prepare($db, $sql);

    if ($types !== '') {

        mysqli_stmt_bind_param(
            $stmt,
            $types,
            ...$args
        );

    }

    mysqli_stmt_execute($stmt);

    return $stmt;

}


// Retrieve multiple records

function rows($sql, $types = '', ...$args) {

    return mysqli_stmt_get_result(
        query($sql, $types, ...$args)
    );

}


// Retrieve one record

function one($sql, $types = '', ...$args) {

    return mysqli_fetch_assoc(
        rows($sql, $types, ...$args)
    );

}


// Resource categories

function categories() {

    return [

        'Mathematics',
        'Science',
        'English Language',
        'Social Studies',
        'Information Technology',
        'Integrated Studies'

    ];

}


// Subscription plans

function plans() {

    return [

        'Basic' => 1500,
        'Pro' => 3000,
        'School' => 8000

    ];

}


// Check active subscription

function subscribed() {

    return logged_in() && (bool)one(

        'SELECT id FROM subscriptions
         WHERE user_id=?
         AND expires_at > NOW()
         LIMIT 1',

        'i',

        $_SESSION['user_id']

    );

}


// Send email

function send_email(
    $to,
    $subject,
    $body,
    $reply = ''
) {

    $from = 'no-reply@example.com';

    if (
        !filter_var($to, FILTER_VALIDATE_EMAIL)
        ||
        ($reply && !filter_var(
            $reply,
            FILTER_VALIDATE_EMAIL
        ))
    ) {

        return false;

    }

    $headers = 'From: ' . $from;

    if ($reply) {

        $headers .= "\r\nReply-To: " . $reply;

    }

    return mail(
        $to,
        $subject,
        $body,
        $headers
    );

}
