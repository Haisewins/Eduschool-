
<?php

require_once __DIR__.'/includes/functions.php';

$errors = [];

$email = is_string(
    $_COOKIE['remember_email'] ?? null
) ? $_COOKIE['remember_email'] : '';

$flash = $_SESSION['flash'] ?? '';

unset($_SESSION['flash']);

if (is_post()) {

    check_csrf();

    $email = post('email');

    $password = $_POST['password'] ?? '';

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || !is_string($password)
        || $password === ''
    ) {

        $errors[] = 'Enter a valid email and password.';

    } else {

        $user = one(

            'SELECT * FROM users WHERE email=?',

            's',

            $email

        );

        if (
            !$user ||
            !password_verify(
                $password,
                $user['password']
            )
        ) {

            $errors[] = 'Invalid email or password.';

        } else {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];

            $_SESSION['role'] = $user['role'];

            $_SESSION['name'] = $user['name'];

            // Remember email cookie

            $options = [

                'expires' => isset($_POST['remember'])
                    ? time() + 30 * 86400
                    : time() - 3600,

                'path' => '/',

                'httponly' => true,

                'samesite' => 'Lax',

                'secure' => !empty($_SERVER['HTTPS'])
                    && $_SERVER['HTTPS'] !== 'off'

            ];

            setcookie(

                'remember_email',

                isset($_POST['remember'])
                    ? $email : '',

                $options

            );

            go('dashboard.php');

        }

    }

}

include __DIR__.'/includes/header.php';

?>

<main class="container section">

    <form class="form-card" method="post">

        <h1>Login</h1>

        <?php if ($flash) { ?>

            <p class="notice">
                <?= e($flash) ?>
            </p>

        <?php } ?>

        <?php errors($errors); ?>

        <?php csrf_field(); ?>

        <label>
            Email Address

            <input type="email"
                   name="email"
                   required
                   value="<?= e($email) ?>">
        </label>

        <label>
            Password

            <input type="password"
                   name="password"
                   required
                   autocomplete="current-password">
        </label>

        <label class="check">

            <input type="checkbox"
                   name="remember"
                   <?= isset(
                       $_COOKIE['remember_email']
                   ) ? 'checked' : '' ?>>

            Remember my email

        </label>

        <button class="btn" type="submit">
            Login
        </button>

        <p>
            New user?
            <a href="register.php">Register</a>
        </p>

    </form>

</main>

<?php include __DIR__.'/includes/footer.php'; ?>
