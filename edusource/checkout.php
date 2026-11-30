<?php

require_once __DIR__.'/includes/functions.php';

require_login();

$plan = is_post()
    ? post('plan')
    : get_value('plan');

$prices = plans();

if (!isset($prices[$plan])) {

    go('pricing.php');

}

if (is_post()) {

    check_csrf();

    if (post('confirm') !== 'yes') {

        http_response_code(400);

        exit('Please confirm the demo payment.');

    }

    query(

        'INSERT INTO subscriptions
        (user_id, plan, amount, expires_at)

        VALUES
        (?,?,?,DATE_ADD(NOW(), INTERVAL 30 DAY))',

        'isi',

        $_SESSION['user_id'],

        $plan,

        $prices[$plan]

    );

    $_SESSION['flash'] =
        'Simulated payment successful.
         No money was charged.';

    go('dashboard.php');

}

include __DIR__.'/includes/header.php';

?>

<main class="container section">

    <form class="form-card" method="post">

        <h1>Checkout</h1>

        <p class="notice">
            Coursework simulation only.
            No real payment or card information
            is collected.
        </p>

        <h2>

            <?= e($plan) ?>

            JMD $<?= number_format(
                $prices[$plan], 2
            ) ?>

        </h2>

        <?php csrf_field(); ?>

        <input type="hidden"
               name="plan"
               value="<?= e($plan) ?>">

        <label class="check">

            <input type="checkbox"
                   name="confirm"
                   value="yes"
                   required>

            Confirm simulated payment

        </label>

        <button class="btn" type="submit">
            Simulate Payment
        </button>

        <a href="pricing.php">Cancel</a>

    </form>

</main>

<?php include __DIR__.'/includes/footer.php'; ?>
