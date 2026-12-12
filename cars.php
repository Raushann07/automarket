<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

// Тілді сақтау
$allowedLanguages = ['kz', 'ru', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLanguages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'kz';

$htmlLang = $lang === 'kz' ? 'kk' : $lang;

// Аудармалар
$texts = [
    'kz' => [
        'title' => 'AutoMarket — Автокөліктер',
        'search_title' => 'Автокөлік іздеу',
        'search_placeholder' => 'Көлік маркасын енгізіңіз...',
        'all_years' => 'Барлық жылдар',
        'newest' => 'Жаңалары алдымен',
        'price_asc' => 'Бағасы: арзаннан қымбатқа',
        'price_desc' => 'Бағасы: қымбаттан арзанға',
        'year_desc' => 'Жылы: жаңадан ескіге',
        'year_asc' => 'Жылы: ескіден жаңасына',
        'search' => 'Іздеу',
        'cars_title' => 'Автокөліктер каталогы',
        'found' => 'Табылған автокөліктер саны:',
        'year' => 'Шыққан жылы:',
        'city' => 'Қала:',
        'details' => 'Толығырақ',
        'empty' => 'Іздеу бойынша автокөлік табылмады.',
        'back' => 'Артқа',
        'next' => 'Келесі',
        'sold' => 'Сатылды',
        'available' => 'Сатылымда',
        'unavailable' => 'Сатып алу қолжетімсіз'
    ],

    'ru' => [
        'title' => 'AutoMarket — Автомобили',
        'search_title' => 'Поиск автомобиля',
        'search_placeholder' => 'Введите марку автомобиля...',
        'all_years' => 'Все годы',
        'newest' => 'Сначала новые',
        'price_asc' => 'Цена: от дешевых к дорогим',
        'price_desc' => 'Цена: от дорогих к дешевым',
        'year_desc' => 'Год: от новых к старым',
        'year_asc' => 'Год: от старых к новым',
        'search' => 'Поиск',
        'cars_title' => 'Каталог автомобилей',
        'found' => 'Количество найденных автомобилей:',
        'year' => 'Год выпуска:',
        'city' => 'Город:',
        'details' => 'Подробнее',
        'empty' => 'По вашему запросу автомобили не найдены.',
        'back' => 'Назад',
        'next' => 'Далее',
        'sold' => 'Продано',
        'available' => 'В продаже',
        'unavailable' => 'Покупка недоступна'
    ],

    'en' => [
        'title' => 'AutoMarket — Cars',
        'search_title' => 'Search for a car',
        'search_placeholder' => 'Enter car brand...',
        'all_years' => 'All years',
        'newest' => 'Newest first',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
        'year_desc' => 'Year: newest to oldest',
        'year_asc' => 'Year: oldest to newest',
        'search' => 'Search',
        'cars_title' => 'Car catalog',
        'found' => 'Number of cars found:',
        'year' => 'Year:',
        'city' => 'City:',
        'details' => 'Details',
        'empty' => 'No cars found for your search.',
        'back' => 'Previous',
        'next' => 'Next',
        'sold' => 'Sold',
        'available' => 'Available',
        'unavailable' => 'Purchase unavailable'
    ]
];

$tCars = $texts[$lang];

// Іздеу және сүзгі
$search = trim($_GET["search"] ?? "");
$year = $_GET["year"] ?? "";
$sort = $_GET["sort"] ?? "newest";

// Пагинация
$limit = 6;
$page = max(1, (int)($_GET["page"] ?? 1));

// Сұраныс
$sql = "SELECT * FROM cars WHERE 1=1";
$params = [];

if ($search !== "") {
    $sql .= " AND (brand LIKE ? OR model LIKE ? OR city LIKE ?)";
    $value = "%$search%";
    $params[] = $value;
    $params[] = $value;
    $params[] = $value;
}

if ($year !== "" && ctype_digit($year)) {
    $sql .= " AND year = ?";
    $params[] = (int)$year;
}

// Көліктер санын есептеу
$countSql = "SELECT COUNT(*) FROM cars WHERE 1=1";
$countParams = [];

if ($search !== "") {
    $countSql .= " AND (brand LIKE ? OR model LIKE ? OR city LIKE ?)";
    $value = "%$search%";
    $countParams[] = $value;
    $countParams[] = $value;
    $countParams[] = $value;
}

if ($year !== "" && ctype_digit($year)) {
    $countSql .= " AND year = ?";
    $countParams[] = (int)$year;
}

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($countParams);

$totalCars = (int)$countStmt->fetchColumn();

$totalPages = max(1, (int)ceil($totalCars / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

// Сұрыптау
$sortOptions = [
    "newest" => "created_at DESC",
    "price_asc" => "price ASC",
    "price_desc" => "price DESC",
    "year_desc" => "year DESC",
    "year_asc" => "year ASC"
];

$orderBy = $sortOptions[$sort] ?? "created_at DESC";

$sql .= " ORDER BY $orderBy LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($htmlLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tCars['title']) ?></title>

    <link rel="stylesheet" href="style.css">

    <style>
        .car-image-wrapper {
            position: relative;
            width: 100%;
        }

        .car-status-badge {
            position: absolute;
            top: 13px;
            right: 13px;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            font-family: Arial, sans-serif;
            z-index: 2;
            box-shadow: 0 3px 12px rgba(0,0,0,0.12);
        }

        .car-status-available {
            background: #edf0e3;
            color: #515b32;
        }

        .car-status-sold {
            background: #fbe8e8;
            color: #b74747;
        }

        .car-status-inline {
            display: inline-block;
            padding: 8px 15px;
            margin-bottom: 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .car-sold-image {
            filter: grayscale(35%);
            opacity: 0.85;
        }

        .car-unavailable {
            display: block;
            background: #fbe8e8;
            color: #b74747;
            padding: 10px 12px;
            margin-top: 12px;
            border-radius: 10px;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
        }
    </style>

</head>
<body>

<?php include 'header.php'; ?>

<section class="search-section">

    <h2><?= $tCars['search_title'] ?></h2>

    <form method="GET" action="cars.php" class="search-box">

        <input
            type="hidden"
            name="lang"
            value="<?= htmlspecialchars($lang) ?>"
        >

        <input
            type="text"
            name="search"
            placeholder="<?= htmlspecialchars($tCars['search_placeholder']) ?>"
            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
        >

        <select name="year">

            <option value="">
                <?= $tCars['all_years'] ?>
            </option>

            <?php for ($y = 1990; $y <= 2026; $y++): ?>

                <option value="<?= $y ?>"
                    <?= $year === (string)$y ? "selected" : "" ?>>

                    <?= $y ?>

                </option>

            <?php endfor; ?>

        </select>

        <select name="sort">

            <option value="newest"
                <?= $sort === "newest" ? "selected" : "" ?>>

                <?= $tCars['newest'] ?>

            </option>

            <option value="price_asc"
                <?= $sort === "price_asc" ? "selected" : "" ?>>

                <?= $tCars['price_asc'] ?>

            </option>

            <option value="price_desc"
                <?= $sort === "price_desc" ? "selected" : "" ?>>

                <?= $tCars['price_desc'] ?>

            </option>

            <option value="year_desc"
                <?= $sort === "year_desc" ? "selected" : "" ?>>

                <?= $tCars['year_desc'] ?>

            </option>

            <option value="year_asc"
                <?= $sort === "year_asc" ? "selected" : "" ?>>

                <?= $tCars['year_asc'] ?>

            </option>

        </select>

        <button type="submit">
            <?= $tCars['search'] ?>
        </button>

    </form>

</section>

<section class="cars-section" id="cars">

    <h2><?= $tCars['cars_title'] ?></h2>

    <p>
        <?= $tCars['found'] ?>
        <strong><?= $totalCars ?></strong>
    </p>

    <div class="cars-grid">

        <?php if (count($cars) > 0): ?>

            <?php foreach ($cars as $car): ?>

                <?php
                $isSold = ($car['status'] === 'sold');
                ?>

                <div class="car-card">

                    <?php if (!empty($car["image"])): ?>

                        <div class="car-image-wrapper">

                            <img
                                src="<?= htmlspecialchars(
                                    $car["image"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"

                                alt="<?= htmlspecialchars(
                                    $car["brand"] . " " . $car["model"],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"

                                loading="lazy"

                                class="<?= $isSold ? 'car-sold-image' : '' ?>"

                                style="width:100%; height:220px; object-fit:cover;"
                            >

                            <?php if ($isSold): ?>

                                <span class="car-status-badge car-status-sold">
                                    <?= $tCars['sold'] ?>
                                </span>

                            <?php else: ?>

                                <span class="car-status-badge car-status-available">
                                    <?= $tCars['available'] ?>
                                </span>

                            <?php endif; ?>

                        </div>

                    <?php endif; ?>

                    <div class="car-info">

                        <?php if (empty($car["image"])): ?>

                            <span class="car-status-inline <?= $isSold
                                ? 'car-status-sold'
                                : 'car-status-available' ?>">

                                <?= $isSold
                                    ? $tCars['sold']
                                    : $tCars['available'] ?>

                            </span>

                        <?php endif; ?>

                        <h3>

                            <?= htmlspecialchars(
                                $car["brand"] . " " . $car["model"],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </h3>

                        <p>

                            <?= $tCars['year'] ?>

                            <?= (int)$car["year"] ?>

                        </p>

                        <p>

                            <?= $tCars['city'] ?>

                            <?= htmlspecialchars(
                                $car["city"],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </p>

                        <div class="car-bottom">

                            <strong>

                                <?= number_format(
                                    (float)$car["price"],
                                    0,
                                    '.',
                                    ' '
                                ) ?> ₸

                            </strong>

                            <a href="car_detail.php?id=<?= (int)$car["id"] ?>&lang=<?= urlencode($lang) ?>">

                                <?= $tCars['details'] ?>

                            </a>

                        </div>

                        <?php if ($isSold): ?>

                            <div class="car-unavailable">

                                <?= $tCars['unavailable'] ?>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="empty-message">

                <?= $tCars['empty'] ?>

            </p>

        <?php endif; ?>

    </div>

    <?php if ($totalPages > 1): ?>

        <div style="text-align:center; margin:30px 0;">

            <?php if ($page > 1): ?>

                <a class="hero-button"

                   href="cars.php?<?= http_build_query([
                       'lang' => $lang,
                       'search' => $search,
                       'year' => $year,
                       'sort' => $sort,
                       'page' => $page - 1
                   ]) ?>">

                    <?= $tCars['back'] ?>

                </a>

            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <a href="cars.php?<?= http_build_query([
                    'lang' => $lang,
                    'search' => $search,
                    'year' => $year,
                    'sort' => $sort,
                    'page' => $i
                ]) ?>"

                   style="
                       display:inline-block;
                       padding:10px 15px;
                       margin:5px;
                       background:<?= $page === $i ? '#697343' : '#eeeeee' ?>;
                       color:<?= $page === $i ? 'white' : '#333' ?>;
                       text-decoration:none;
                       border-radius:5px;
                   ">

                    <?= $i ?>

                </a>

            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>

                <a class="hero-button"

                   href="cars.php?<?= http_build_query([
                       'lang' => $lang,
                       'search' => $search,
                       'year' => $year,
                       'sort' => $sort,
                       'page' => $page + 1
                   ]) ?>">

                    <?= $tCars['next'] ?>

                </a>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</section>

<?php include 'footer.php'; ?>

</body>
</html>