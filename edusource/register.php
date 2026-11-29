
<?php

require_once __DIR__.'/includes/functions.php';

$errors = [];
$name = '';
$email = '';

if (is_post()) {

    check_csrf();

    $name = post('name');
    $email = post('email');

    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Validate name

    if (strlen($name) < 2 || strlen($name) > 100) {

        $errors[] = 'Enter a name of 2–100 characters.';

    }

    // Validate email

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 254
    ) {

        $errors[] = 'Enter a valid email address.';

    }

    // Validate password

    if (
        !is_string($password)
        || strlen($password) < 8
        || strlen($password) > 72
    ) {

        $errors[] = 'Password must be 8–72 bytes.';

    }

    // Confirm password

    if ($password !== $confirm) {

        $errors[] = 'Passwords do not match.';

    }

    // Check duplicate email

    if (!$errors && one(
        'SELECT id FROM users WHERE email=?',
        's',
        $email
    )) {

        $errors[] = 'Email already registered.';

    }

    // Insert customer

    if (!$errors) {

        try {

            query(

                'INSERT INTO users(name,email,password)
                 VALUES(?,?,?)',

                'sss',

                $name,

                $email,

                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                )

            );

        } catch (mysqli_sql_exception $ex) {

            if ($ex->getCode() === 1062) {

                $errors[] = 'Email already registered.';

            } else {

                throw $ex;

            }

        }

        // Send welcome email

        if (!$errors) {

            $sent = send_email(

                $email,

                'Welcome to EduSource Jamaica',

                "Welcome $name!
                 Your registration is complete."

            );

            $_SESSION['flash'] = $sent

                ? 'Account created. Welcome email accepted
                   by mail transport.'

                : 'Account created. Welcome email could
                   not be sent; check mail configuration.';

            go('login.php');

        }

    }

}

include __DIR__.'/includes/header.php';

?>

<main class="container section">

    <form class="form-card" method="post">

        <h1>Create an Account</h1>

        <?php errors($errors); ?>

        <?php csrf_field(); ?>

        <label>
            Full Name

            <input type="text"
                   name="name"
                   required
                   maxlength="100"
                   value="<?= e($name) ?>">
        </label>

        <label>
            Email Address

            <input type="email"
                   name="email"
                   required
                   maxlength="254"
                   value="<?= e($email) ?>">
        </label>

        <label>
            Password

            <input type="password"
                   name="password"
                   required
                   minlength="8"
                   autocomplete="new-password">
        </label>

        <label>
            Confirm Password

            <input type="password"
                   name="confirm"
                   required
                   autocomplete="new-password">
        </label>

        <button class="btn" type="submit">
            Register
        </button>

        <p>
            Already registered?
            <a href="login.php">Login</a>
        </p>

    </form>

</main>

<?php include __DIR__.'/includes/footer.php'; ?>

