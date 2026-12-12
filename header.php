<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Тілді таңдау
$allowedLanguages = ['kz', 'ru', 'en'];

if (
    isset($_GET['lang']) &&
    in_array($_GET['lang'], $allowedLanguages, true)
) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'kz';

if (!in_array($lang, $allowedLanguages, true)) {
    $lang = 'kz';
}

// Аудармалар
$translations = [
    'kz' => [
        'home' => 'Басты бет',
        'cars' => 'Автокөліктер',
        'add_car' => 'Автокөлік қосу',
        'favorites' => 'Таңдаулылар',
        'my_requests' => 'Маған келген өтінімдер',
        'buy_requests' => 'Менің өтінімдерім',
        'messages' => 'Хабарламалар',
        'profile' => 'Профиль',
        'login' => 'Кіру',
        'register' => 'Тіркелу',
        'logout' => 'Шығу',
        'admin' => 'Админ панелі',
        'hello' => 'Сәлем',
        'hero_title' => 'Өзіңе лайық көлікті',
        'hero_title2' => 'оңай тап.',
        'hero_desc' => 'Көліктерді ізде, бағаларын салыстыр және өз таңдауыңды жаса. Барлығы бір платформада.',
        'view_cars' => 'Көліктерді қарау →',
        'add_vehicle' => 'Көлік қосу',
        'platform' => 'Біздің платформа',
        'platform_desc' => 'Көлік сатып алу мен сатудың ыңғайлы жолы.',
        'trust' => 'Сенімді таңдау',
        'published' => 'Жарияланған көліктер',
        'users' => 'Тіркелген қолданушылар',
        'available' => 'Қолжетімді платформа',
        'advantages' => 'АРТЫҚШЫЛЫҚТАРЫМЫЗ',
        'features' => 'AutoMarket мүмкіндіктері',
        'features_desc' => 'Көлікпен жұмыс істеуге қажетті барлық мүмкіндік бір жерде',
        'fast_search' => 'Жылдам іздеу',
        'fast_desc' => 'Маркасы, моделі, жылы және қаласы бойынша қажетті көлікті тап.',
        'favorite_desc' => 'Ұнаған көліктеріңді сақтап, кейін қайта қарай аласың.',
        'sell' => 'Көлік сату',
        'sell_desc' => 'Өз көлігіңді платформаға қосып, басқа қолданушыларға ұсын.',
        'three_steps' => 'ҮШ ҚАРАПАЙЫМ ҚАДАМ',
        'how_to' => 'Платформаны қалай қолдануға болады?',
        'step_register' => 'Тіркелу',
        'step_register_desc' => 'Жеке аккаунтыңды ашып, платформаға кір.',
        'step_search' => 'Көлік іздеу',
        'step_search_desc' => 'Қажетті көлікті тауып, толық ақпаратын қара.',
        'step_publish' => 'Жариялау',
        'step_publish_desc' => 'Өз көлігіңді қосып, сатуға ұсын.',
        'start' => 'Өзіңе лайық көлікті іздеуді баста!',
        'start_desc' => 'AutoMarket арқылы қажетті көлікті оңай таба аласың.',
        'see_cars' => 'Көліктерді көру →'
    ],

    'ru' => [
        'home' => 'Главная',
        'cars' => 'Автомобили',
        'add_car' => 'Добавить автомобиль',
        'favorites' => 'Избранное',
        'my_requests' => 'Полученные заявки',
        'buy_requests' => 'Мои заявки',
        'messages' => 'Сообщения',
        'profile' => 'Профиль',
        'login' => 'Войти',
        'register' => 'Регистрация',
        'logout' => 'Выйти',
        'admin' => 'Панель администратора',
        'hello' => 'Привет',
        'hero_title' => 'Найди подходящий автомобиль',
        'hero_title2' => 'легко.',
        'hero_desc' => 'Ищи автомобили, сравнивай цены и делай свой выбор. Всё на одной платформе.',
        'view_cars' => 'Смотреть автомобили →',
        'add_vehicle' => 'Добавить автомобиль',
        'platform' => 'Наша платформа',
        'platform_desc' => 'Удобный способ покупки и продажи автомобилей.',
        'trust' => 'Надёжный выбор',
        'published' => 'Опубликованные автомобили',
        'users' => 'Зарегистрированные пользователи',
        'available' => 'Доступная платформа',
        'advantages' => 'НАШИ ПРЕИМУЩЕСТВА',
        'features' => 'Возможности AutoMarket',
        'features_desc' => 'Все необходимые инструменты для работы с автомобилями в одном месте',
        'fast_search' => 'Быстрый поиск',
        'fast_desc' => 'Найди нужный автомобиль по марке, модели, году и городу.',
        'favorite_desc' => 'Сохраняй понравившиеся автомобили и возвращайся к ним позже.',
        'sell' => 'Продажа автомобиля',
        'sell_desc' => 'Добавь свой автомобиль на платформу и предложи его другим пользователям.',
        'three_steps' => 'ТРИ ПРОСТЫХ ШАГА',
        'how_to' => 'Как пользоваться платформой?',
        'step_register' => 'Регистрация',
        'step_register_desc' => 'Создай аккаунт и войди на платформу.',
        'step_search' => 'Поиск автомобиля',
        'step_search_desc' => 'Найди нужный автомобиль и посмотри подробную информацию.',
        'step_publish' => 'Публикация',
        'step_publish_desc' => 'Добавь свой автомобиль и предложи его к продаже.',
        'start' => 'Начни поиск подходящего автомобиля!',
        'start_desc' => 'С AutoMarket ты легко найдёшь нужный автомобиль.',
        'see_cars' => 'Смотреть автомобили →'
    ],

    'en' => [
        'home' => 'Home',
        'cars' => 'Cars',
        'add_car' => 'Add a car',
        'favorites' => 'Favorites',
        'my_requests' => 'Received requests',
        'buy_requests' => 'My requests',
        'messages' => 'Messages',
        'profile' => 'Profile',
        'login' => 'Login',
        'register' => 'Register',
        'logout' => 'Logout',
        'admin' => 'Admin panel',
        'hello' => 'Hello',
        'hero_title' => 'Find the right car',
        'hero_title2' => 'with ease.',
        'hero_desc' => 'Search for cars, compare prices and make your choice. Everything on one platform.',
        'view_cars' => 'Browse cars →',
        'add_vehicle' => 'Add a car',
        'platform' => 'Our platform',
        'platform_desc' => 'A convenient way to buy and sell cars.',
        'trust' => 'A trusted choice',
        'published' => 'Published cars',
        'users' => 'Registered users',
        'available' => 'Available platform',
        'advantages' => 'OUR ADVANTAGES',
        'features' => 'AutoMarket features',
        'features_desc' => 'Everything you need to work with cars in one place',
        'fast_search' => 'Quick search',
        'fast_desc' => 'Find a car by brand, model, year and city.',
        'favorite_desc' => 'Save cars you like and view them later.',
        'sell' => 'Sell a car',
        'sell_desc' => 'Add your car to the platform and offer it to other users.',
        'three_steps' => 'THREE SIMPLE STEPS',
        'how_to' => 'How to use the platform?',
        'step_register' => 'Register',
        'step_register_desc' => 'Create an account and sign in to the platform.',
        'step_search' => 'Find a car',
        'step_search_desc' => 'Find the car you need and view its details.',
        'step_publish' => 'Publish',
        'step_publish_desc' => 'Add your car and offer it for sale.',
        'start' => 'Start looking for your ideal car!',
        'start_desc' => 'Find the car you need easily with AutoMarket.',
        'see_cars' => 'View cars →'
    ]
];

$t = $translations[$lang];

// Оқылмаған хабарламалар саны
$headerUnreadCount = null;

if (isset($_SESSION['user_id'])) {

    try {

        require_once __DIR__ . '/db.php';

        $headerMessageStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM messages
            WHERE receiver_id = ?
            AND is_read = 0
        ");

        $headerMessageStmt->execute([
            (int)$_SESSION['user_id']
        ]);

        $headerUnreadCount =
            (int)$headerMessageStmt->fetchColumn();

    } catch (Throwable $headerError) {

        error_log($headerError->getMessage());

    }
}

// Қазіргі беттің параметрлерін сақтау
$languageParams = $_GET;

$languageParams['lang'] = 'kz';
$kzUrl = '?' . http_build_query($languageParams);

$languageParams['lang'] = 'ru';
$ruUrl = '?' . http_build_query($languageParams);

$languageParams['lang'] = 'en';
$enUrl = '?' . http_build_query($languageParams);

// Мәзір сілтемелері
function pageWithLanguage($page, $lang) {
    return $page . '?lang=' . urlencode($lang);
}

$headerCurrentPage = basename(
    $_SERVER['SCRIPT_NAME'] ?? ''
);
?>

<style>

#automarket-header,
#automarket-header * {
    box-sizing: border-box !important;
    font-family: Arial, Helvetica, sans-serif !important;
}

#automarket-header {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    max-width: none !important;
    height: auto !important;
    margin: 0 !important;
    padding: 14px 4% !important;
    background: #ffffff !important;
    color: #343a29 !important;
    display: block !important;
    border-radius: 0 !important;
    border-bottom: 1px solid #edf0e3 !important;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    z-index: 9999 !important;
}

/* Бірінші қатар */

#automarket-header .am-header-top {
    width: 100%;
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 15px;
    margin-bottom: 16px;
}

/* Логотип */

#automarket-header .logo {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    color: #343a29 !important;
    text-decoration: none !important;
    white-space: nowrap;
    margin: 0 !important;
    padding: 0 !important;
    background: transparent !important;
}

#automarket-header .logo-icon {
    width: 60px !important;
    height: 42px !important;
    flex-shrink: 0;
}

#automarket-header .logo-icon path {
    stroke: #697343;
    stroke-width: 3;
    stroke-linecap: round;
    stroke-linejoin: round;
    fill: none;
}

#automarket-header .logo-icon circle {
    fill: #697343;
}

#automarket-header .logo-text {
    font-size: 30px !important;
    font-weight: 800 !important;
    letter-spacing: -1px !important;
    line-height: 1.2 !important;
    color: #343a29 !important;
}

#automarket-header .logo-text span {
    color: #343a29 !important;
}

/* Бірінші қатардың оң жағы */

#automarket-header .am-header-right {
    display: flex;
    align-items: center;
    gap: 20px;
    min-width: 0;
}

/* Пайдаланушының аты */

#automarket-header .am-user-name {
    color: #515b32 !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    padding: 8px !important;
    margin: 0 !important;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 260px;
}

/* Тіл ауыстыру */

#automarket-header .language-switcher {
    display: flex !important;
    align-items: center !important;
    gap: 7px !important;
    margin: 0 !important;
    flex-shrink: 0;
}

#automarket-header .language-switcher a {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    width: 46px !important;
    height: 44px !important;
    padding: 0 !important;
    margin: 0 !important;
    border: none !important;
    border-radius: 11px !important;
    background: #edf0e3 !important;
    color: #515b32 !important;
    text-decoration: none !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    transition: 0.2s;
}

#automarket-header .language-switcher a.active,
#automarket-header .language-switcher a:hover {
    background: #697343 !important;
    color: #ffffff !important;
}

/* Екінші қатар — мәзір */

#automarket-header .navbar {
    width: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    overflow: visible !important;
}

#automarket-header .navbar a {
    display: inline-flex !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 6px;
    min-height: 42px !important;
    max-width: 100%;
    flex-shrink: 0;
    padding: 11px 14px !important;
    margin: 0 !important;
    border: none !important;
    border-radius: 12px !important;
    background: #f3f4ed !important;
    color: #343a29 !important;
    text-decoration: none !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    line-height: 1.3 !important;
    white-space: normal !important;
    text-align: center;
    transition: 0.2s;
}

#automarket-header .navbar a:hover,
#automarket-header .navbar a.am-active {
    background: #697343 !important;
    color: #ffffff !important;
}

/* Хабарламалар белгісі */

#automarket-header .am-message-link {
    position: relative;
}

#automarket-header .am-message-icon {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    stroke: currentColor;
    stroke-width: 1.8;
    fill: none;
    stroke-linecap: round;
    stroke-linejoin: round;
}

#automarket-header .am-unread-badge {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    min-width: 21px;
    height: 21px;
    padding: 0 5px;
    border-radius: 20px;
    background: #c94b4b !important;
    color: #ffffff !important;
    font-size: 11px !important;
    font-weight: bold;
    flex-shrink: 0;
}

/* Мәзір астындағы автоматты аралық */

#automarket-header-space {
    display: block !important;
    width: 100% !important;
    height: 135px;
    flex-shrink: 0;
    margin: 0 !important;
    padding: 0 !important;
}

/* Телефон және планшет */

@media (max-width: 750px) {

    #automarket-header {
        padding: 10px 3% !important;
        max-height: 45vh;
        overflow-y: auto;
    }

    #automarket-header .am-header-top {
        gap: 8px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    #automarket-header .logo-text {
        font-size: 24px !important;
    }

    #automarket-header .logo-icon {
        width: 45px !important;
        height: 35px !important;
    }

    #automarket-header .am-header-right {
        gap: 8px;
        flex-wrap: wrap;
    }

    #automarket-header .am-user-name {
        font-size: 12px !important;
        max-width: 150px;
        padding: 4px !important;
    }

    #automarket-header .language-switcher {
        gap: 5px !important;
    }

    #automarket-header .language-switcher a {
        width: 34px !important;
        height: 34px !important;
        font-size: 13px !important;
        border-radius: 9px !important;
    }

    #automarket-header .navbar {
        gap: 6px !important;
    }

    #automarket-header .navbar a {
        font-size: 12px !important;
        padding: 9px 11px !important;
        min-height: 35px !important;
        border-radius: 10px !important;
    }
}

@media (max-width: 380px) {

    #automarket-header .logo-text {
        font-size: 20px !important;
    }

    #automarket-header .logo-icon {
        width: 38px !important;
    }

    #automarket-header .language-switcher a {
        width: 30px !important;
        height: 32px !important;
    }
}

/* Түбіртекті басып шығару */

@media print {

    #automarket-header,
    #automarket-header-space {
        display: none !important;
    }
}

</style>

<header class="header" id="automarket-header">

    <div class="am-header-top">

        <a
            href="<?= htmlspecialchars(
                pageWithLanguage('index.php', $lang)
            ) ?>"
            class="logo"
        >

            <svg
                class="logo-icon"
                viewBox="0 0 100 65"
                xmlns="http://www.w3.org/2000/svg"
                aria-label="AutoMarket car logo"
            >

                <path d="M8 42 L15 30 Q18 25 27 24 L38 23 L51 11 Q56 7 65 8 L78 10 Q84 11 89 19 L95 29 L98 42"/>

                <path d="M5 43 Q5 36 13 36 L94 36 Q99 36 99 43 L99 49 L91 49"/>

                <path d="M9 49 L20 49 M38 49 L75 49"/>

                <path d="M25 24 L38 24 L50 13"/>

                <path d="M61 11 L76 13 Q82 14 86 23 L91 29 L46 29"/>

                <circle cx="28" cy="49" r="7"/>

                <circle cx="82" cy="49" r="7"/>

            </svg>

            <span class="logo-text">
                Auto<span>Market</span>
            </span>

        </a>

        <div class="am-header-right">

            <?php if (isset($_SESSION['user_id'])): ?>

                <span class="am-user-name">

                    <?= $t['hello'] ?>,

                    <?= htmlspecialchars(
                        $_SESSION['user_name'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>

            <?php endif; ?>

            <div class="language-switcher">

                <a
                    href="<?= htmlspecialchars($kzUrl) ?>"
                    class="<?= $lang === 'kz' ? 'active' : '' ?>"
                >
                    KZ
                </a>

                <a
                    href="<?= htmlspecialchars($ruUrl) ?>"
                    class="<?= $lang === 'ru' ? 'active' : '' ?>"
                >
                    RU
                </a>

                <a
                    href="<?= htmlspecialchars($enUrl) ?>"
                    class="<?= $lang === 'en' ? 'active' : '' ?>"
                >
                    EN
                </a>

            </div>

        </div>

    </div>

    <nav class="navbar">

        <a
            href="<?= htmlspecialchars(
                pageWithLanguage('index.php', $lang)
            ) ?>"
            class="<?= $headerCurrentPage === 'index.php'
                ? 'am-active' : '' ?>"
        >
            <?= $t['home'] ?>
        </a>

        <a
            href="<?= htmlspecialchars(
                pageWithLanguage('cars.php', $lang)
            ) ?>"
            class="<?= $headerCurrentPage === 'cars.php'
                ? 'am-active' : '' ?>"
        >
            <?= $t['cars'] ?>
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <?php if (
                isset($_SESSION['role']) &&
                $_SESSION['role'] === 'admin'
            ): ?>

                <a
                    href="<?= htmlspecialchars(
                        pageWithLanguage('admin.php', $lang)
                    ) ?>"
                    class="<?= $headerCurrentPage === 'admin.php'
                        ? 'am-active' : '' ?>"
                >
                    <?= $t['admin'] ?>
                </a>

            <?php endif; ?>

            <a
                href="<?= htmlspecialchars(
                    pageWithLanguage('add_car.php', $lang)
                ) ?>"
                class="<?= $headerCurrentPage === 'add_car.php'
                    ? 'am-active' : '' ?>"
            >
                <?= $t['add_car'] ?>
            </a>

            <a
                href="<?= htmlspecialchars(
                    pageWithLanguage('favorites.php', $lang)
                ) ?>"
                class="<?= $headerCurrentPage === 'favorites.php'
                    ? 'am-active' : '' ?>"
            >
                <?= $t['favorites'] ?>
            </a>

            <a
                href="<?= htmlspecialchars(
                    pageWithLanguage('seller_requests.php', $lang)
                ) ?>"
                class="<?= $headerCurrentPage === 'seller_requests.php'
                    ? 'am-active' : '' ?>"
            >
                <?= $t['my_requests'] ?>
            </a>

            <a
                href="<?= htmlspecialchars(
                    pageWithLanguage('my_requests.php', $lang)
                ) ?>"
                class="<?= $headerCurrentPage === 'my_requests.php'
                    ? 'am-active' : '' ?>"
            >
                <?= $t['buy_requests'] ?>
            </a>

            <!-- Хабарламалар -->

            <a
                href="<?= htmlspecialchars(
                    pageWithLanguage('messages.php', $lang)
                ) ?>"
                class="am-message-link <?= in_array(
                    $headerCurrentPage,
                    ['messages.php', 'conversation.php'],
                    true
                ) ? 'am-active' : '' ?>"
            >

                <svg
                    class="am-message-icon"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5z"/>
                </svg>

                <?= $t['messages'] ?>

                <?php if (
                    $headerUnreadCount !== null &&
                    $headerUnreadCount > 0
                ): ?>

                    <span class="am-unread-badge">

                        <?= $headerUnreadCount > 99
                            ? '99+'
                            : $headerUnreadCount ?>

                    </span>

                <?php endif; ?>

            </a>

            <a
                href="<?= htmlspecialchars(
                    pageWithLanguage('profile.php', $lang)
                ) ?>"
                class="<?= $headerCurrentPage === 'profile.php'
                    ? 'am-active' : '' ?>"
            >
                <?= $t['profile'] ?>
            </a>

            <a href="<?= htmlspecialchars(
                pageWithLanguage('logout.php', $lang)
            ) ?>">
                <?= $t['logout'] ?>
            </a>

        <?php else: ?>

            <a
                href="<?= htmlspecialchars(
                    pageWithLanguage('register.php', $lang)
                ) ?>"
                class="<?= $headerCurrentPage === 'register.php'
                    ? 'am-active' : '' ?>"
            >
                <?= $t['register'] ?>
            </a>

            <a
                href="<?= htmlspecialchars(
                    pageWithLanguage('login.php', $lang)
                ) ?>"
                class="<?= $headerCurrentPage === 'login.php'
                    ? 'am-active' : '' ?>"
            >
                <?= $t['login'] ?>
            </a>

        <?php endif; ?>

    </nav>

</header>

<div
    id="automarket-header-space"
    aria-hidden="true"
></div>

<script>

(function () {

    const header = document.getElementById(
        'automarket-header'
    );

    const spacer = document.getElementById(
        'automarket-header-space'
    );

    function updateHeaderSpace() {

        if (header && spacer) {

            spacer.style.height =
                header.offsetHeight + 'px';

        }
    }

    updateHeaderSpace();

    window.addEventListener(
        'load',
        updateHeaderSpace
    );

    window.addEventListener(
        'resize',
        updateHeaderSpace
    );

    if (
        header &&
        typeof ResizeObserver !== 'undefined'
    ) {

        const observer = new ResizeObserver(
            updateHeaderSpace
        );

        observer.observe(header);
    }

})();

</script>