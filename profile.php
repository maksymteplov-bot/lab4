<?php
session_start();

$sessionName = isset($_SESSION['username']) ? $_SESSION['username'] : null;
$cookieName = isset($_COOKIE['username']) ? $_COOKIE['username'] : null;
$savedAtSession = isset($_SESSION['saved_at']) ? $_SESSION['saved_at'] : '—';
$savedAtCookie = isset($_COOKIE['saved_at']) ? $_COOKIE['saved_at'] : '—';

$displayName = $sessionName !== null ? $sessionName : $cookieName;

$pageTitle = 'Профіль користувача';
$activePage = 'profile';
include_once 'header.php';
?>
        <section class="card" aria-labelledby="profile-heading">
            <h2 id="profile-heading">Вітання користувача</h2>

            <?php if ($displayName !== null): ?>
                <div class="result-summary">
                    <p class="result-main">
                        Вітаємо, <strong><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></strong>!
                    </p>
                    <p class="result-note">
                        Ім&rsquo;я успішно передано на іншу сторінку сайту без повторного введення.
                    </p>
                </div>
            <?php else: ?>
                <div class="alert alert-error" role="status">
                    Ім&rsquo;я користувача ще не задано ні в сесії, ні в cookies.
                    Поверніться на <a href="index.php">головну сторінку</a> та заповніть форму.
                </div>
            <?php endif; ?>

            <div class="table-wrap">
                <table class="result-table">
                    <thead>
                        <tr>
                            <th scope="col">Механізм</th>
                            <th scope="col">Змінна PHP</th>
                            <th scope="col">Значення імені</th>
                            <th scope="col">Час збереження</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Сесія</td>
                            <td><code>$_SESSION['username']</code></td>
                            <td>
                                <?= $sessionName !== null
                                    ? htmlspecialchars($sessionName, ENT_QUOTES, 'UTF-8')
                                    : '<span class="empty-val">відсутнє</span>' ?>
                            </td>
                            <td><?= htmlspecialchars($savedAtSession, ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                        <tr>
                            <td>Cookies</td>
                            <td><code>$_COOKIE['username']</code></td>
                            <td>
                                <?= $cookieName !== null
                                    ? htmlspecialchars($cookieName, ENT_QUOTES, 'UTF-8')
                                    : '<span class="empty-val">відсутнє</span>' ?>
                            </td>
                            <td><?= htmlspecialchars($savedAtCookie, ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn btn-primary">Змінити ім&rsquo;я</a>
                <a href="compare.php" class="btn btn-secondary">Перейти до порівняння</a>
            </div>
        </section>

        <section class="card" aria-labelledby="debug-heading">
            <h2 id="debug-heading">Вміст суперглобальних масивів</h2>
            <div class="status-grid">
                <div class="status-box">
                    <span class="status-label">Масив <code>$_SESSION</code></span>
                    <pre class="code-dump"><?= htmlspecialchars(print_r($_SESSION, true), ENT_QUOTES, 'UTF-8') ?></pre>
                </div>
                <div class="status-box">
                    <span class="status-label">Масив <code>$_COOKIE</code></span>
                    <pre class="code-dump"><?= htmlspecialchars(print_r($_COOKIE, true), ENT_QUOTES, 'UTF-8') ?></pre>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
