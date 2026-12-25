<?php
session_start();

$sessionName = isset($_SESSION['username']) ? $_SESSION['username'] : null;
$cookieName = isset($_COOKIE['username']) ? $_COOKIE['username'] : null;

$pageTitle = 'Порівняння сесій і cookies';
$activePage = 'compare';
include_once 'header.php';
?>
        <section class="card" aria-labelledby="current-heading">
            <h2 id="current-heading">Перевірка збереженого імені на сторінці порівняння</h2>
            <div class="status-grid">
                <div class="status-box">
                    <span class="status-label">Зчитано з <code>$_SESSION['username']</code></span>
                    <p class="status-value">
                        <?= $sessionName !== null
                            ? htmlspecialchars($sessionName, ENT_QUOTES, 'UTF-8')
                            : '<span class="empty-val">не задано</span>' ?>
                    </p>
                </div>
                <div class="status-box">
                    <span class="status-label">Зчитано з <code>$_COOKIE['username']</code></span>
                    <p class="status-value">
                        <?= $cookieName !== null
                            ? htmlspecialchars($cookieName, ENT_QUOTES, 'UTF-8')
                            : '<span class="empty-val">не задано</span>' ?>
                    </p>
                </div>
            </div>

            <div class="result-summary">
                <p class="result-note">
                    <?php if ($sessionName !== null && $cookieName !== null): ?>
                        Обидва механізми активні: значення <strong><?= htmlspecialchars($sessionName, ENT_QUOTES, 'UTF-8') ?></strong>
                        доступне одночасно в <code>$_SESSION</code> та <code>$_COOKIE</code>.
                    <?php elseif ($sessionName !== null && $cookieName === null): ?>
                        Cookie видалено або вимкнено, але ім&rsquo;я <strong><?= htmlspecialchars($sessionName, ENT_QUOTES, 'UTF-8') ?></strong>
                        продовжує зберігатися на сервері в сесії.
                    <?php elseif ($sessionName === null && $cookieName !== null): ?>
                        Сесію очищено, але ім&rsquo;я <strong><?= htmlspecialchars($cookieName, ENT_QUOTES, 'UTF-8') ?></strong>
                        залишилося у браузері в cookies.
                    <?php else: ?>
                        Дані відсутні. Введіть ім&rsquo;я користувача на <a href="index.php">головній сторінці</a>.
                    <?php endif; ?>
                </p>
            </div>
        </section>

        <section class="card" aria-labelledby="compare-heading">
            <h2 id="compare-heading">Порівняння механізмів сесій та HTTP Cookies</h2>
            <div class="table-wrap">
                <table class="result-table">
                    <thead>
                        <tr>
                            <th scope="col">Критерій</th>
                            <th scope="col">Cookies (<code>$_COOKIE</code>)</th>
                            <th scope="col">Сесії (<code>$_SESSION</code>)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Місце зберігання даних</td>
                            <td>На стороні клієнта (у браузері користувача)</td>
                            <td>На стороні сервера (у клієнта зберігається лише ідентифікатор <code>PHPSESSID</code>)</td>
                        </tr>
                        <tr>
                            <td>Обмеження розміру</td>
                            <td>Невеликий обсяг (зазвичай до 4 КБ на один cookie)</td>
                            <td>Обмежується ресурсами сервера та налаштуваннями PHP</td>
                        </tr>
                        <tr>
                            <td>Вплив на HTTP-трафік</td>
                            <td>Усі cookies передаються з кожним HTTP-запитом до сервера</td>
                            <td>Передається лише короткий ідентифікатор сесії (SID)</td>
                        </tr>
                        <tr>
                            <td>Час життя</td>
                            <td>Задається параметром <code>expire</code> у <code>setcookie()</code> (може переживати закриття браузера)</td>
                            <td>Зазвичай до закриття браузера або виклику <code>session_destroy()</code></td>
                        </tr>
                        <tr>
                            <td>Безпека та доступ із клієнта</td>
                            <td>Користувач може переглядати й змінювати значення (зокрема через <code>document.cookie</code>, якщо не задано <code>HttpOnly</code>)</td>
                            <td>Клієнт не має прямого доступу до вмісту змінних сесії на сервері</td>
                        </tr>
                        <tr>
                            <td>Типове призначення</td>
                            <td>Збереження налаштувань інтерфейсу, теми, мови, тривалого впізнавання</td>
                            <td>Автентифікація, кошик покупок, тимчасовий стан роботи користувача</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn btn-primary">На головну</a>
                <a href="profile.php" class="btn btn-ghost">До профілю</a>
            </div>
        </section>
    </main>
</body>
</html>
