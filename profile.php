
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

// Тілді таңдау
$allowedLanguages = ['kz', 'ru', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLanguages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'kz';
$htmlLang = $lang === 'kz' ? 'kk' : $lang;

// Аудармалар
$profileTexts = [
    'kz' => [
        'not_found' => 'Қолданушы табылмады!',
        'title' => 'Менің профилім',
        'subtitle' => 'Жеке кабинет',
        'status' => '● Белсенді қолданушы',
        'user_id' => 'Қолданушы ID',
        'name' => 'Аты-жөні',
        'email' => 'Email мекенжайы',
        'cards' => 'Менің карталарым',
        'cards_desc' => 'Демонстрациялық картаны басқару',
        'purchase_history' => 'Сатып алу тарихы',
        'purchase_desc' => 'Сатып алған автокөліктерім',
        'sale_history' => 'Сату тарихы',
        'sale_desc' => 'Сатқан автокөліктерім',
        'home' => '← Басты бетке оралу'
    ],

    'ru' => [
        'not_found' => 'Пользователь не найден!',
        'title' => 'Мой профиль',
        'subtitle' => 'Личный кабинет',
        'status' => '● Активный пользователь',
        'user_id' => 'ID пользователя',
        'name' => 'Имя и фамилия',
        'email' => 'Адрес электронной почты',
        'cards' => 'Мои карты',
        'cards_desc' => 'Управление демонстрационной картой',
        'purchase_history' => 'История покупок',
        'purchase_desc' => 'Купленные автомобили',
        'sale_history' => 'История продаж',
        'sale_desc' => 'Проданные автомобили',
        'home' => '← Вернуться на главную'
    ],

    'en' => [
        'not_found' => 'User not found!',
        'title' => 'My profile',
        'subtitle' => 'Personal account',
        'status' => '● Active user',
        'user_id' => 'User ID',
        'name' => 'Full name',
        'email' => 'Email address',
        'cards' => 'My cards',
        'cards_desc' => 'Manage your demo card',
        'purchase_history' => 'Purchase history',
        'purchase_desc' => 'My purchased cars',
        'sale_history' => 'Sales history',
        'sale_desc' => 'My sold cars',
        'home' => '← Return to homepage'
    ]
];

$tProfile = $profileTexts[$lang];

// Кіруді тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die($tProfile['not_found']);
}

$firstLetter = strtoupper(mb_substr($user['name'], 0, 1, 'UTF-8'));
?>

<?php include 'header.php'; ?>

<style>
/* Жоғарғы мәзір */
.header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 18px !important;
    flex-wrap: wrap !important;
    padding: 18px 5% !important;
}

.header .navbar {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    gap: 9px !important;
}

.header .navbar a {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 10px 15px !important;
    border-radius: 13px !important;
    background: #f2f4eb !important;
    color: #454d32 !important;
    text-decoration: none !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    transition: 0.2s ease !important;
    border: 1px solid transparent !important;
}

.header .navbar a:hover {
    background: #697343 !important;
    color: white !important;
    transform: translateY(-2px);
}

.header .navbar span {
    color: #454d32 !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    padding: 8px 10px !important;
}

/* Профиль беті */
.profile-section {
    min-height: 650px;
    padding: 45px 20px 65px;
    background: #f5f6f0;
    font-family: Arial, sans-serif;
}

.profile-title {
    text-align: center;
    font-size: 30px;
    color: #343a29;
    margin: 0 0 10px;
}

.profile-subtitle {
    text-align: center;
    color: #858a75;
    font-size: 14px;
    margin-bottom: 32px;
}

.profile-card {
    max-width: 570px;
    margin: 0 auto;
    padding: 35px;
    background: white;
    border: 1px solid #e7e9dc;
    border-radius: 24px;
    box-shadow: 0 12px 35px rgba(52, 58, 41, 0.07);
}

.profile-top {
    text-align: center;
    padding-bottom: 25px;
    border-bottom: 1px solid #eceee4;
    margin-bottom: 25px;
}

.profile-avatar {
    width: 90px;
    height: 90px;
    margin: 0 auto 15px;
    border-radius: 28px;
    background: linear-gradient(135deg, #858d5c, #515b32);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    font-weight: bold;
    box-shadow: 0 7px 18px rgba(105, 115, 67, 0.18);
}

.profile-top h2 {
    color: #343a29;
    font-size: 23px;
    margin: 0 0 10px;
}

.profile-status {
    display: inline-block;
    padding: 7px 14px;
    border-radius: 20px;
    background: #edf0e3;
    color: #697343;
    font-size: 12px;
    font-weight: 600;
}

.profile-info {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 17px;
    margin-bottom: 12px;
    background: #f8f9f5;
    border: 1px solid #edf0e5;
    border-radius: 16px;
    transition: 0.2s;
}

.profile-info:hover {
    background: #f0f2e8;
    transform: translateY(-2px);
}

.info-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border-radius: 14px;
    background: #e7eadb;
    color: #697343;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    font-weight: bold;
}

.info-text {
    min-width: 0;
}

.info-text span {
    display: block;
    color: #858a75;
    font-size: 12px;
    margin-bottom: 5px;
}

.info-text p {
    color: #343a29;
    font-size: 15px;
    font-weight: 600;
    margin: 0;
    overflow-wrap: anywhere;
}

/* Жаңа профиль бөлімдері */
.profile-actions {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #eceee4;
}

.profile-action {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 16px;
    margin-bottom: 12px;
    background: #f8f9f5;
    border: 1px solid #e7eadb;
    border-radius: 16px;
    text-decoration: none;
    color: #343a29;
    transition: 0.2s ease;
}

.profile-action:hover {
    background: #edf0e3;
    border-color: #697343;
    transform: translateY(-2px);
}

.action-icon {
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: #e7eadb;
    color: #697343;
}

.action-icon svg {
    width: 24px;
    height: 24px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.action-text {
    flex: 1;
    min-width: 0;
}

.action-text h3 {
    margin: 0 0 5px;
    color: #515b32;
    font-size: 15px;
}

.action-text p {
    margin: 0;
    color: #858a75;
    font-size: 12px;
}

.action-arrow {
    color: #697343;
    font-size: 22px;
}

.profile-button {
    display: block;
    width: fit-content;
    margin: 25px auto 0;
    padding: 13px 25px;
    background: #697343;
    color: white;
    text-decoration: none;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 600;
    transition: 0.2s;
}

.profile-button:hover {
    background: #515b32;
    transform: translateY(-2px);
}

@media (max-width: 700px) {
    .header {
        justify-content: center !important;
    }

    .header .navbar {
        justify-content: center !important;
    }

    .profile-card {
        padding: 25px 18px;
    }

    .profile-title {
        font-size: 26px;
    }
}
</style>

<section class="profile-section">

    <h1 class="profile-title">
        <?= htmlspecialchars($tProfile['title']) ?>
    </h1>

    <p class="profile-subtitle">
        <?= htmlspecialchars($tProfile['subtitle']) ?>
    </p>

    <div class="profile-card">

        <div class="profile-top">

            <div class="profile-avatar">
                <?= htmlspecialchars($firstLetter, ENT_QUOTES, 'UTF-8') ?>
            </div>

            <h2>
                <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>
            </h2>

            <span class="profile-status">
                <?= htmlspecialchars($tProfile['status']) ?>
            </span>

        </div>

        <div class="profile-info">
            <div class="info-icon">#</div>
            <div class="info-text">
                <span><?= htmlspecialchars($tProfile['user_id']) ?></span>
                <p><?= (int)$user['id'] ?></p>
            </div>
        </div>

        <div class="profile-info">
            <div class="info-icon">А</div>
            <div class="info-text">
                <span><?= htmlspecialchars($tProfile['name']) ?></span>
                <p><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>

        <div class="profile-info">
            <div class="info-icon">@</div>
            <div class="info-text">
                <span><?= htmlspecialchars($tProfile['email']) ?></span>
                <p><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>

        <!-- Жаңа бөлімдер -->
        <div class="profile-actions">

            <!-- Менің карталарым -->
            <a href="my_cards.php?lang=<?= urlencode($lang) ?>"
               class="profile-action">

                <div class="action-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="2" y="4" width="20" height="16" rx="3"/>
                        <path d="M2 9h20"/>
                        <path d="M6 15h4"/>
                    </svg>
                </div>

                <div class="action-text">
                    <h3><?= htmlspecialchars($tProfile['cards']) ?></h3>
                    <p><?= htmlspecialchars($tProfile['cards_desc']) ?></p>
                </div>

                <span class="action-arrow">›</span>

            </a>

            <!-- Сатып алу тарихы -->
            <a href="purchase_history.php?lang=<?= urlencode($lang) ?>"
               class="profile-action">

                <div class="action-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 3h2l3 12h11l3-9H6"/>
                        <circle cx="9" cy="20" r="1"/>
                        <circle cx="18" cy="20" r="1"/>
                    </svg>
                </div>

                <div class="action-text">
                    <h3><?= htmlspecialchars($tProfile['purchase_history']) ?></h3>
                    <p><?= htmlspecialchars($tProfile['purchase_desc']) ?></p>
                </div>

                <span class="action-arrow">›</span>

            </a>

            <!-- Сату тарихы -->
            <a href="sale_history.php?lang=<?= urlencode($lang) ?>"
               class="profile-action">

                <div class="action-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 12h18"/>
                        <path d="M16 7l5 5-5 5"/>
                        <path d="M3 5v14"/>
                    </svg>
                </div>

                <div class="action-text">
                    <h3><?= htmlspecialchars($tProfile['sale_history']) ?></h3>
                    <p><?= htmlspecialchars($tProfile['sale_desc']) ?></p>
                </div>

                <span class="action-arrow">›</span>

            </a>

        </div>

        <a href="index.php?lang=<?= urlencode($lang) ?>"
           class="profile-button">

            <?= htmlspecialchars($tProfile['home']) ?>

        </a>

    </div>

</section>

<?php include 'footer.php'; ?>
