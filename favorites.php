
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
$texts = [
    'kz' => [
        'title' => 'Таңдаулы автокөліктер',
        'year' => 'Жылы:',
        'city' => 'Қала:',
        'details' => 'Толығырақ',
        'remove' => 'Таңдаулылардан өшіру',
        'removed' => 'Көлік таңдаулылардан өшірілді.',
        'empty_title' => 'Таңдаулы автокөліктер әзірге жоқ',
        'empty_text' => 'Ұнаған көліктеріңізді таңдаулыларға қосыңыз.',
        'view_cars' => 'Автокөліктерді көру',
        'security' => 'Қауіпсіздік қатесі!',
        'price' => 'Бағасы:',
        'no_image' => 'Фото жоқ'
    ],

    'ru' => [
        'title' => 'Избранные автомобили',
        'year' => 'Год:',
        'city' => 'Город:',
        'details' => 'Подробнее',
        'remove' => 'Удалить из избранного',
        'removed' => 'Автомобиль удалён из избранного.',
        'empty_title' => 'В избранном пока нет автомобилей',
        'empty_text' => 'Добавьте понравившиеся автомобили в избранное.',
        'view_cars' => 'Смотреть автомобили',
        'security' => 'Ошибка безопасности!',
        'price' => 'Цена:',
        'no_image' => 'Нет фото'
    ],

    'en' => [
        'title' => 'Favorite cars',
        'year' => 'Year:',
        'city' => 'City:',
        'details' => 'Details',
        'remove' => 'Remove from favorites',
        'removed' => 'Car removed from favorites.',
        'empty_title' => 'No favorite cars yet',
        'empty_text' => 'Add the cars you like to your favorites.',
        'view_cars' => 'Browse cars',
        'security' => 'Security error!',
        'price' => 'Price:',
        'no_image' => 'No photo'
    ]
];

$tFavorites = $texts[$lang];

// Кіруді тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];

if (empty($_SESSION['favorites_token'])) {
    $_SESSION['favorites_token'] = bin2hex(random_bytes(32));
}

$message = "";

// Таңдаулылардан өшіру
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !isset($_SESSION['favorites_token']) ||
        !hash_equals($_SESSION['favorites_token'], $token)
    ) {
        die($tFavorites['security']);
    }

    $carId = (int)($_POST['car_id'] ?? 0);

    if ($carId > 0) {
        $stmt = $pdo->prepare(
            "DELETE FROM favorites WHERE user_id = ? AND car_id = ?"
        );
        $stmt->execute([$userId, $carId]);

        $message = $tFavorites['removed'];
    }
}

// Таңдаулы көліктерді алу
$sql = "SELECT c.*
        FROM favorites f
        INNER JOIN cars c ON f.car_id = c.id
        WHERE f.user_id = ?
        ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Суреттің дұрыс жолын анықтау
function getFavoriteImage($image)
{
    $image = trim((string)$image);

    if ($image === '') {
        return '';
    }

    // Интернеттегі толық сілтеме
    if (filter_var($image, FILTER_VALIDATE_URL)) {
        $scheme = strtolower(parse_url($image, PHP_URL_SCHEME));

        if (in_array($scheme, ['http', 'https'], true)) {
            return $image;
        }

        return '';
    }

    // Жергілікті сурет жолы
    $image = str_replace('\\', '/', $image);
    $image = ltrim($image, '/');

    // Егер тек файл атауы сақталса
    if (strpos($image, '/') === false) {
        $image = 'uploads/cars/' . $image;
    }

    return $image;
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($htmlLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tFavorites['title']) ?> | AutoMarket</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .favorites-section {
            padding: 45px 7%;
            min-height: 500px;
        }

        .favorites-section h1 {
            margin-bottom: 25px;
            color: #343a29;
        }

        .favorites-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .favorite-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px #0000000d;
        }

        .favorite-card img {
            display: block;
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .favorite-no-image {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf0e3;
            color: #697343;
        }

        .favorite-info {
            padding: 20px;
        }

        .favorite-info h3 {
            margin-bottom: 10px;
            color: #343a29;
        }

        .favorite-info p {
            margin: 8px 0;
        }

        .favorite-price {
            color: #697343;
            font-weight: bold;
            margin: 15px 0 !important;
        }

        .favorite-info a,
        .favorite-info button {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            background: #697343;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            margin: 4px 3px 0 0;
        }

        .favorite-info button {
            background: #858d5c;
        }

        .favorite-info a:hover,
        .favorite-info button:hover {
            background: #515b32;
        }

        .empty-favorites {
            padding: 35px;
            background: white;
            border-radius: 12px;
            text-align: center;
        }

        .empty-favorites a {
            display: inline-block;
            margin-top: 18px;
            padding: 12px 20px;
            background: #697343;
            color: white;
            border-radius: 7px;
            text-decoration: none;
        }

        .message {
            margin-bottom: 20px;
            padding: 12px;
            background: #e8ebdc;
            border-radius: 7px;
        }

        @media (max-width: 800px) {
            .favorites-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .favorites-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<section class="favorites-section">

    <h1><?= htmlspecialchars($tFavorites['title']) ?></h1>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (count($cars) > 0): ?>

        <div class="favorites-grid">

            <?php foreach ($cars as $car): ?>

                <?php
                $imageUrl = getFavoriteImage($car['image'] ?? '');
                ?>

                <div class="favorite-card">

                    <?php if ($imageUrl !== ''): ?>

                        <img
                            src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($car['brand'] . ' ' . $car['model'], ENT_QUOTES, 'UTF-8') ?>"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >

                        <div class="favorite-no-image" style="display:none;">
                            <?= htmlspecialchars($tFavorites['no_image']) ?>
                        </div>

                    <?php else: ?>

                        <div class="favorite-no-image">
                            <?= htmlspecialchars($tFavorites['no_image']) ?>
                        </div>

                    <?php endif; ?>

                    <div class="favorite-info">

                        <h3>
                            <?= htmlspecialchars($car['brand'] . ' ' . $car['model'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($tFavorites['year']) ?>
                            <?= (int)$car['year'] ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($tFavorites['city']) ?>
                            <?= htmlspecialchars($car['city'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p class="favorite-price">
                            <?= htmlspecialchars($tFavorites['price']) ?>
                            <?= number_format((float)$car['price'], 0, '.', ' ') ?> ₸
                        </p>

                        <a href="car_detail.php?id=<?= (int)$car['id'] ?>&lang=<?= urlencode($lang) ?>">
                            <?= htmlspecialchars($tFavorites['details']) ?>
                        </a>

                        <form method="POST"
                              action="favorites.php?lang=<?= urlencode($lang) ?>"
                              style="display:inline;">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['favorites_token'], ENT_QUOTES, 'UTF-8') ?>"
                            >

                            <input
                                type="hidden"
                                name="car_id"
                                value="<?= (int)$car['id'] ?>"
                            >

                            <button type="submit">
                                <?= htmlspecialchars($tFavorites['remove']) ?>
                            </button>
                        </form>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-favorites">
            <h3><?= htmlspecialchars($tFavorites['empty_title']) ?></h3>

            <p><?= htmlspecialchars($tFavorites['empty_text']) ?></p>

            <a href="cars.php?lang=<?= urlencode($lang) ?>">
                <?= htmlspecialchars($tFavorites['view_cars']) ?>
            </a>
        </div>

    <?php endif; ?>

</section>

<?php include 'footer.php'; ?>

</body>
</html>
