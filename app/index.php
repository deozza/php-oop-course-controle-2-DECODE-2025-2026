<?php

require __DIR__ . '/vendor/autoload.php';

session_start();

/**
 * Connexion DB
 */
function getDbConnexion(): PDO
{
    $host = 'php-oop-exercice-db'; // mets 'localhost' si hors Docker
    $db = 'blog';
    $user = 'root';
    $password = 'password';

    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

    return new PDO(
        $dsn,
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}

/**
 * Auth helpers
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Pagination helpers
 */
function getPage(): int
{
    return isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
}

function getLimit(): int
{
    return isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 10;
}

function getPostsCount(): int
{
    $stmt = getDbConnexion()->query("SELECT COUNT(*) FROM posts");
    return (int) $stmt->fetchColumn();
}

function getPagination(): array
{
    $postsCount = getPostsCount();
    $limit = getLimit();

    return [
        'pagesCount' => (int) ceil($postsCount / $limit),
        'currentPage' => getPage(),
    ];
}

function getPosts(): array
{
    $page = getPage();
    $limit = getLimit();
    $offset = ($page - 1) * $limit;

    $sql = "
        SELECT 
            posts.id,
            posts.title,
            posts.created_at,
            users.name,
            users.id AS user_id
        FROM posts
        INNER JOIN users ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
        LIMIT :limit OFFSET :offset
    ";

    $pdo = getDbConnexion();
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}
?>

<!doctype html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Wonderful blog</title>
</head>

<body class="min-h-full bg-gray-50">
<main class="min-h-full">

    <!-- NAV -->
    <div class="flex h-24 bg-gray-900 items-center justify-center">
        <div class="w-11/12 flex justify-end space-x-4">
            <a href="/" class="text-white">Homepage</a>

            <?php if (isLoggedIn()): ?>
                <a href="/blogs/new.php" class="text-white">Create post</a>
                <a href="/profile.php" class="text-white">Profile</a>
                <a href="/logout.php" class="text-white">Logout</a>
            <?php else: ?>
                <a href="/login.php" class="text-white">Login</a>
                <a href="/register.php" class="text-white">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="flex flex-col w-11/12 mx-auto mt-8">
        <h1 class="text-4xl mb-6 text-center">Wonderful blog</h1>

        <div class="space-y-4">
            <?php foreach (getPosts() as $post): ?>
                <div class="border border-gray-300 p-4 bg-white rounded">
                    <a href="/blogs/index.php?id=<?= $post['id'] ?>"
                       class="text-2xl font-semibold">
                        <?= htmlspecialchars($post['title']) ?>
                    </a>

                    <p class="text-sm text-gray-600">
                        By
                        <a href="/users.php?id=<?= $post['user_id'] ?>"
                           class="underline">
                            <?= htmlspecialchars($post['name']) ?>
                        </a>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- PAGINATION -->
        <div class="flex justify-center space-x-4 mt-8">
            <?php for ($i = 1; $i <= getPagination()['pagesCount']; $i++): ?>
                <?php if ($i !== getPagination()['currentPage']): ?>
                    <a href="/?page=<?= $i ?>"
                       class="text-lg underline text-gray-700">
                        <?= $i ?>
                    </a>
                <?php else: ?>
                    <span class="text-xl font-bold"><?= $i ?></span>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </div>

</main>
</body>
</html>
