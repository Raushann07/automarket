
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Тілді таңдау
$allowedLanguages = ['kz', 'ru', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLanguages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'kz';
$htmlLang = $lang === 'kz' ? 'kk' : $lang;

// Аудармалар
$adminTexts = [
    'kz' => [
        'page_title' => 'Админ панелі',
        'heading' => 'Басқару панелі',
        'welcome' => 'Қош келдіңіз,',
        'administrator' => 'Администратор',
        'total_users' => 'Барлық пайдаланушылар',
        'total_cars' => 'Барлық автокөліктер',
        'total_admins' => 'Әкімшілер',
        'users' => 'Пайдаланушылар',
        'people' => 'адам',
        'cars' => 'Автокөліктер',
        'vehicles' => 'көлік',
        'name' => 'Аты-жөні',
        'email' => 'Email',
        'role' => 'Рөлі',
        'admin' => 'Әкімші',
        'user' => 'Пайдаланушы',
        'no_users' => 'Пайдаланушылар жоқ',
        'brand' => 'Маркасы',
        'model' => 'Моделі',
        'price' => 'Бағасы',
        'no_cars' => 'Автокөліктер жоқ'
    ],

    'ru' => [
        'page_title' => 'Панель администратора',
        'heading' => 'Панель управления',
        'welcome' => 'Добро пожаловать,',
        'administrator' => 'Администратор',
        'total_users' => 'Всего пользователей',
        'total_cars' => 'Всего автомобилей',
        'total_admins' => 'Администраторы',
        'users' => 'Пользователи',
        'people' => 'чел.',
        'cars' => 'Автомобили',
        'vehicles' => 'авто',
        'name' => 'Имя и фамилия',
        'email' => 'Email',
        'role' => 'Роль',
        'admin' => 'Администратор',
        'user' => 'Пользователь',
        'no_users' => 'Пользователей нет',
        'brand' => 'Марка',
        'model' => 'Модель',
        'price' => 'Цена',
        'no_cars' => 'Автомобилей нет'
    ],

    'en' => [
        'page_title' => 'Admin Panel',
        'heading' => 'Dashboard',
        'welcome' => 'Welcome,',
        'administrator' => 'Administrator',
        'total_users' => 'Total users',
        'total_cars' => 'Total cars',
        'total_admins' => 'Administrators',
        'users' => 'Users',
        'people' => 'people',
        'cars' => 'Cars',
        'vehicles' => 'cars',
        'name' => 'Full name',
        'email' => 'Email',
        'role' => 'Role',
        'admin' => 'Administrator',
        'user' => 'User',
        'no_users' => 'No users',
        'brand' => 'Brand',
        'model' => 'Model',
        'price' => 'Price',
        'no_cars' => 'No cars'
    ]
];

$tAdmin = $adminTexts[$lang];

require_once 'db.php';

// Тек админ кіре алады
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php?lang=" . urlencode($lang));
    exit;
}

// Статистика
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalCars = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$totalAdmins = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();

// Пайдаланушылар
$users = $pdo->query("
    SELECT id, name, email, role
    FROM users
    ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Автокөліктер
$cars = $pdo->query("
    SELECT id, brand, model, price
    FROM cars
    ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($htmlLang, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tAdmin['page_title'] ?> | AutoMarket</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f5f6f0;
        }

        .admin {
            max-width: 1250px;
            margin: 40px auto;
            padding: 0 25px 60px;
        }

        .admin-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .admin-heading h1 {
            font-size: 32px;
            color: #343a29;
            margin-bottom: 8px;
        }

        .admin-heading p {
            color: #777d6a;
        }

        .admin-label {
            background: #e8ecd9;
            color: #59633a;
            padding: 10px 18px;
            border-radius: 30px;
            font-weight: 600;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(50, 60, 30, 0.05);
            border: 1px solid #eceee5;
        }

        .stat-card p {
            color: #858a78;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            color: #515b32;
            font-size: 32px;
        }

        .admin-section {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(50, 60, 30, 0.04);
            border: 1px solid #eceee5;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .section-heading h2 {
            font-size: 21px;
            color: #343a29;
        }

        .count {
            background: #edf0e3;
            color: #59633a;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .admin-table th {
            text-align: left;
            padding: 15px;
            background: #f5f6f0;
            color: #6a7159;
            font-size: 13px;
            font-weight: 600;
        }

        .admin-table th:first-child {
            border-radius: 10px 0 0 10px;
        }

        .admin-table th:last-child {
            border-radius: 0 10px 10px 0;
        }

        .admin-table td {
            padding: 16px 15px;
            border-bottom: 1px solid #eff0e9;
            color: #424735;
            font-size: 14px;
        }

        .admin-table tr:last-child td {
            border-bottom: none;
        }

        .admin-table tbody tr:hover {
            background: #fafbf7;
        }

        .table-id {
            color: #929783 !important;
            font-weight: 600;
        }

        .role {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .role-admin {
            background: #e8ecd9;
            color: #515b32;
        }

        .role-user {
            background: #edf1f5;
            color: #5c6d7d;
        }

        .car-price {
            font-weight: 700;
            color: #515b32 !important;
            white-space: nowrap;
        }

        .empty-message {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        @media (max-width: 750px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .admin {
                margin-top: 25px;
                padding: 0 15px 40px;
            }

            .admin-section {
                padding: 17px;
            }

            .admin-heading h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<main class="admin">

    <div class="admin-heading">
        <div>
            <h1><?= $tAdmin['heading'] ?></h1>
            <p>
                <?= $tAdmin['welcome'] ?>
                <?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?>!
            </p>
        </div>

        <span class="admin-label"><?= $tAdmin['administrator'] ?></span>
    </div>

    <div class="stats">

        <div class="stat-card">
            <p><?= $tAdmin['total_users'] ?></p>
            <h2><?= (int)$totalUsers ?></h2>
        </div>

        <div class="stat-card">
            <p><?= $tAdmin['total_cars'] ?></p>
            <h2><?= (int)$totalCars ?></h2>
        </div>

        <div class="stat-card">
            <p><?= $tAdmin['total_admins'] ?></p>
            <h2><?= (int)$totalAdmins ?></h2>
        </div>

    </div>

    <section class="admin-section">

        <div class="section-heading">
            <h2><?= $tAdmin['users'] ?></h2>
            <span class="count"><?= count($users) ?> <?= $tAdmin['people'] ?></span>
        </div>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?= $tAdmin['name'] ?></th>
                        <th><?= $tAdmin['email'] ?></th>
                        <th><?= $tAdmin['role'] ?></th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="table-id">
                                    #<?= (int)$user['id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <span class="role role-admin"><?= $tAdmin['admin'] ?></span>
                                    <?php else: ?>
                                        <span class="role role-user"><?= $tAdmin['user'] ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="empty-message">
                                <?= $tAdmin['no_users'] ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

    <section class="admin-section">

        <div class="section-heading">
            <h2><?= $tAdmin['cars'] ?></h2>
            <span class="count"><?= count($cars) ?> <?= $tAdmin['vehicles'] ?></span>
        </div>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?= $tAdmin['brand'] ?></th>
                        <th><?= $tAdmin['model'] ?></th>
                        <th><?= $tAdmin['price'] ?></th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($cars) > 0): ?>
                        <?php foreach ($cars as $car): ?>
                            <tr>
                                <td class="table-id">
                                    #<?= (int)$car['id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($car['brand'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($car['model'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td class="car-price">
                                    <?= number_format((float)$car['price'], 0, '.', ' ') ?> ₸
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="empty-message">
                                <?= $tAdmin['no_cars'] ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>
