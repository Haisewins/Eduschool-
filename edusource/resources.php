
<?php

require_once __DIR__.'/includes/functions.php';

$search = get_value('search');

$category = get_value('category');

if (!in_array($category, categories(), true)) {

    $category = '';

}

$like = '%' . $search . '%';

$result = rows(

    "SELECT * FROM resources

     WHERE (title LIKE ? OR description LIKE ?)

     AND (? = '' OR category=?)

     ORDER BY title",

    'ssss',

    $like,
    $like,
    $category,
    $category

);

$active = subscribed();

include __DIR__.'/includes/header.php';

?>

<main class="container section">

    <h1>Resource Library</h1>

    <form class="filters" method="get">

        <label>

            Search

            <input name="search"
                   value="<?= e($search) ?>"
                   placeholder="Search resources">

        </label>

        <label>

            Category

            <select name="category">

                <option value="">
                    All Categories
                </option>

                <?php foreach (categories() as $cat) { ?>

                    <option
                        <?= $cat === $category
                            ? 'selected' : '' ?>>

                        <?= e($cat) ?>

                    </option>

                <?php } ?>

            </select>

        </label>

        <button class="btn" type="submit">
            Search
        </button>

        <a href="resources.php">Clear</a>

    </form>

    <p>
        <?= mysqli_num_rows($result) ?>
        resource(s) found.
    </p>

    <div class="category-grid">

        <?php while (
            $resource = mysqli_fetch_assoc($result)
        ) { ?>

            <article class="category-card">

                <p class="eyebrow">

                    <?= e($resource['category']) ?>

                </p>

                <h2>

                    <?= e($resource['title']) ?>

                </h2>

                <p>

                    <?= e($resource['description']) ?>

                </p>

                <a class="btn"

                   href="<?= $active

                       ? 'download.php?id='
                         . (int)$resource['id']

                       : 'pricing.php' ?>">

                    <?= $active

                        ? 'Download'

                        : 'Subscribe to download' ?>

                </a>

            </article>

        <?php } ?>

    </div>

</main>

<?php include __DIR__.'/includes/footer.php'; ?>
