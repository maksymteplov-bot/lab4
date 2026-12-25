<?php
session_start();

$error = '';
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : 'save';

    if ($action === 'save') {
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';

        $nameLength = function_exists('mb_strlen') ? mb_strlen($username, 'UTF-8') : strlen($username);

        if ($username === '') {
            $error = 'Будь ласка, введіть ім\'я користувача перед збереженням.';
        } elseif ($nameLength > 60) {
            $error = 'Ім\'я користувача не повинно перевищувати 60 символів.';
        } else {
            $savedAt = date('d.m.Y H:i:s');

            // Реєстрація змінної в сесії
            $_SESSION['username'] = $username;
            $_SESSION['saved_at'] = $savedAt;

            // Реєстрація змінної в cookies (термін дії — 1 година)
            setcookie('username', $username, time() + 3600, '/');
            setcookie('saved_at', $savedAt, time() + 3600, '/');

            header('Location: index.php?status=saved');
            exit;
        }
    } elseif ($action === 'clear_cookie') {
        setcookie('username', '', time() - 3600, '/');
        setcookie('saved_at', '', time() - 3600, '/');
        header('Location: index.php?status=cookie_cleared');
        exit;
    } elseif ($action === 'clear_session') {
        unset($_SESSION['username'], $_SESSION['saved_at']);
        header('Location: index.php?status=session_cleared');
        exit;
    } elseif ($action === 'clear_all') {
        $_SESSION = [];
        session_destroy();
        setcookie('username', '', time() - 3600, '/');
        setcookie('saved_at', '', time() - 3600, '/');
        header('Location: index.php?status=all_cleared');
        exit;
    }
}

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'saved') {
        $notice = 'Ім\'я користувача збережено у змінній сесії ($_SESSION) та у файлах cookies ($_COOKIE).';
    } elseif ($_GET['status'] === 'cookie_cleared') {
        $notice = 'Змінні cookie видалено. Значення в сесії залишилося незмінним.';
    } elseif ($_GET['status'] === 'session_cleared') {
        $notice = 'Змінні сесії очищено. Значення в cookies залишилося незмінним.';
    } elseif ($_GET['status'] === 'all_cleared') {
        $notice = 'Дані сесії та cookies повністю очищено.';
    }
}

$sessionName = isset($_SESSION['username']) ? $_SESSION['username'] : null;
$cookieName = isset($_COOKIE['username']) ? $_COOKIE['username'] : null;
$inputValue = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $inputValue = trim($_POST['username']);
} elseif ($sessionName !== null) {
    $inputValue = $sessionName;
} elseif ($cookieName !== null) {
    $inputValue = $cookieName;
}

$pageTitle = 'Головна';
$activePage = 'index';
include_once 'header.php';
?>
        <section class="card" aria-labelledby="form-heading">
            <h2 id="form-heading">Введення імені користувача</h2>
            <p class="subtitle-text">
                Введіть своє ім&rsquo;я. Після надсилання форми воно одночасно зберігається у
                <code>$_SESSION['username']</code> (на сервері) та у <code>$_COOKIE['username']</code> (у браузері на 1 годину).
            </p>

            <?php if ($error !== ''): ?>
                <div class="alert alert-error" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($notice !== ''): ?>
                <div class="alert alert-success" role="status">
                    <?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="index.php" class="name-form" novalidate>
                <input type="hidden" name="action" value="save">
                <div class="field-group">
                    <label for="username">Ім&rsquo;я користувача</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        maxlength="60"
                        placeholder="Наприклад, Максим"
                        value="<?= htmlspecialchars($inputValue, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Зберегти ім&rsquo;я</button>
                    <a href="profile.php" class="btn btn-secondary">Перейти до профілю</a>
                    <a href="compare.php" class="btn btn-ghost">Порівняти механізми</a>
                </div>
            </form>
        </section>

        <section class="card" aria-labelledby="state-heading">
            <h2 id="state-heading">Поточний стан збережених даних</h2>
            <div class="status-grid">
                <div class="status-box">
                    <span class="status-label">Сесія (<code>$_SESSION['username']</code>)</span>
                    <p class="status-value">
                        <?php if ($sessionName !== null): ?>
                            <?= htmlspecialchars($sessionName, ENT_QUOTES, 'UTF-8') ?>
                        <?php else: ?>
                            <span class="empty-val">не задано</span>
                        <?php endif; ?>
                    </p>
                    <p class="status-meta">
                        ID сесії: <code><?= htmlspecialchars(session_id(), ENT_QUOTES, 'UTF-8') ?></code>
                    </p>
                </div>

                <div class="status-box">
                    <span class="status-label">Cookies (<code>$_COOKIE['username']</code>)</span>
                    <p class="status-value">
                        <?php if ($cookieName !== null): ?>
                            <?= htmlspecialchars($cookieName, ENT_QUOTES, 'UTF-8') ?>
                        <?php else: ?>
                            <span class="empty-val">не задано</span>
                        <?php endif; ?>
                    </p>
                    <p class="status-meta">
                        Термін дії cookie: 3600 с (1 година)
                    </p>
                </div>
            </div>

            <div class="toolbar-actions">
                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="clear_cookie">
                    <button type="submit" class="btn btn-ghost">Видалити лише cookie</button>
                </form>
                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="clear_session">
                    <button type="submit" class="btn btn-ghost">Очистити лише сесію</button>
                </form>
                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="clear_all">
                    <button type="submit" class="btn btn-danger">Очистити все</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
