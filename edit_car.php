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

if (!in_array($lang, $allowedLanguages, true)) {
    $lang = 'kz';
}

$htmlLang = $lang === 'kz' ? 'kk' : $lang;

// Аудармалар
$editTexts = [
    'kz' => [
        'page_title' => 'Автокөлікті өзгерту',
        'title' => 'Автокөлік мәліметтерін өзгерту',
        'not_found' => 'Автокөлік табылмады немесе оны өзгертуге рұқсатыңыз жоқ!',
        'required' => 'Барлық міндетті өрістерді толтырыңыз.',
        'length' => 'Мәтін ұзындығы тым үлкен.',
        'year' => 'Шыққан жылын дұрыс енгізіңіз.',
        'price' => 'Бағасын дұрыс енгізіңіз.',
        'image' => 'Сурет сілтемесі дұрыс емес.',
        'image_scheme' => 'Сурет сілтемесі http немесе https арқылы басталуы керек.',
        'brand' => 'Маркасы',
        'model' => 'Моделі',
        'city' => 'Қала',
        'image_placeholder' => 'Сурет сілтемесі',
        'description' => 'Сипаттамасы',
        'save' => 'Өзгерістерді сақтау',
        'sold' => 'Бұл автокөлік сатылып кеткен. Мәліметтерін өзгертуге болмайды!',
        'security_error' => 'Қауіпсіздік қатесі!',
        'back' => 'Автокөлікке қайту'
    ],

    'ru' => [
        'page_title' => 'Редактирование автомобиля',
        'title' => 'Изменение информации об автомобиле',
        'not_found' => 'Автомобиль не найден или у вас нет разрешения на его изменение!',
        'required' => 'Заполните все обязательные поля.',
        'length' => 'Слишком большая длина текста.',
        'year' => 'Укажите правильный год выпуска.',
        'price' => 'Укажите правильную цену.',
        'image' => 'Ссылка на изображение указана неверно.',
        'image_scheme' => 'Ссылка на изображение должна начинаться с http или https.',
        'brand' => 'Марка',
        'model' => 'Модель',
        'city' => 'Город',
        'image_placeholder' => 'Ссылка на изображение',
        'description' => 'Описание',
        'save' => 'Сохранить изменения',
        'sold' => 'Этот автомобиль уже продан. Изменение данных запрещено!',
        'security_error' => 'Ошибка безопасности!',
        'back' => 'Вернуться к автомобилю'
    ],

    'en' => [
        'page_title' => 'Edit car',
        'title' => 'Edit car information',
        'not_found' => 'Car not found or you do not have permission to edit it!',
        'required' => 'Please fill in all required fields.',
        'length' => 'The text is too long.',
        'year' => 'Please enter a valid year of manufacture.',
        'price' => 'Please enter a valid price.',
        'image' => 'Invalid image link.',
        'image_scheme' => 'The image link must start with http or https.',
        'brand' => 'Brand',
        'model' => 'Model',
        'city' => 'City',
        'image_placeholder' => 'Image link',
        'description' => 'Description',
        'save' => 'Save changes',
        'sold' => 'This car has already been sold. Editing is not allowed!',
        'security_error' => 'Security error!',
        'back' => 'Back to car'
    ]
];

$tEdit = $editTexts[$lang];

require_once 'db.php';

// Пайдаланушыны тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

// Автокөлік иесін тексеру
$stmt = $pdo->prepare("
    SELECT * FROM cars
    WHERE id = ? AND user_id = ?
");

$stmt->execute([$id, $userId]);

$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    http_response_code(404);
    die($tEdit['not_found']);
}

// Автокөлік мәртебесі
$isSold = ($car['status'] !== 'available');

// Қауіпсіздік токені
if (empty($_SESSION['edit_car_token'])) {
    $_SESSION['edit_car_token'] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Сатылған көлікті өзгертуге тыйым салу
    if ($isSold) {
        http_response_code(409);
        die($tEdit['sold']);
    }

    // CSRF токенін тексеру
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['edit_car_token'], $token)
    ) {
        http_response_code(403);
        die($tEdit['security_error']);
    }

    $brand = trim($_POST["brand"] ?? "");
    $model = trim($_POST["model"] ?? "");
    $year = (int)($_POST["year"] ?? 0);

    // Бағаны дұрыс оқу
    $priceInput = trim($_POST["price"] ?? "0");

    $priceInput = str_replace(
        [' ', ','],
        ['', '.'],
        $priceInput
    );

    $price = is_numeric($priceInput)
        ? (float)$priceInput
        : 0;

    $city = trim($_POST["city"] ?? "");
    $imageInput = trim($_POST["image"] ?? "");
    $description = trim($_POST["description"] ?? "");

    // Сурет бос болса, бұрынғы суретті сақтау
    $image = $imageInput !== ""
        ? $imageInput
        : ($car['image'] ?? '');

    if ($brand === "" || $model === "" || $city === "") {

        $message = $tEdit['required'];

    } elseif (
        mb_strlen($brand) > 100 ||
        mb_strlen($model) > 100 ||
        mb_strlen($city) > 100
    ) {

        $message = $tEdit['length'];

    } elseif ($year < 1990 || $year > 2026) {

        $message = $tEdit['year'];

    } elseif ($price <= 0 || !is_finite($price)) {

        $message = $tEdit['price'];

    } elseif (
        $imageInput !== "" &&
        !filter_var($imageInput, FILTER_VALIDATE_URL) &&
        !preg_match(
            '/^uploads\/cars\/[a-zA-Z0-9_.-]+\.(jpg|jpeg|png|webp)$/i',
            $imageInput
        )
    ) {

        $message = $tEdit['image'];

    } elseif (
        filter_var($imageInput, FILTER_VALIDATE_URL) &&
        !in_array(
            parse_url($imageInput, PHP_URL_SCHEME),
            ["http", "https"],
            true
        )
    ) {

        $message = $tEdit['image_scheme'];

    } else {

        // Тек сатылымдағы көлікті өзгерту
        $sql = "
            UPDATE cars
            SET brand = ?,
                model = ?,
                year = ?,
                price = ?,
                city = ?,
                image = ?,
                description = ?
            WHERE id = ?
            AND user_id = ?
            AND status = 'available'
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $brand,
            $model,
            $year,
            $price,
            $city,
            $image,
            $description,
            $id,
            $userId
        ]);

        // Сақтау кезінде көлік сатылып кетпегенін тексеру
        $check = $pdo->prepare("
            SELECT status FROM cars
            WHERE id = ? AND user_id = ?
        ");

        $check->execute([$id, $userId]);

        $currentStatus = $check->fetchColumn();

        if ($currentStatus === false) {
            http_response_code(404);
            die($tEdit['not_found']);
        }

        if ($currentStatus !== 'available') {
            http_response_code(409);
            die($tEdit['sold']);
        }

        header(
            "Location: car_detail.php?id=" .
            $id .
            "&lang=" .
            urlencode($lang)
        );

        exit;
    }

    // Қате болса, енгізілген мәндерді сақтау
    $car['brand'] = $brand;
    $car['model'] = $model;
    $car['year'] = $year;
    $car['price'] = $price;
    $car['city'] = $city;
    $car['image'] = $image;
    $car['description'] = $description;
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($htmlLang, ENT_QUOTES, 'UTF-8') ?>">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= $tEdit['page_title'] ?> - AutoMarket</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .edit-sold-box {
            max-width: 600px;
            margin: 30px auto;
            padding: 35px;
            background: white;
            border: 1px solid #e5e8dc;
            border-radius: 20px;
            text-align: center;
        }

        .edit-sold-message {
            background: #fbe8e8;
            color: #b74747;
            padding: 20px;
            border-radius: 12px;
            font-weight: 600;
            line-height: 1.6;
        }

        .edit-back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 13px 22px;
            background: #697343;
            color: white;
            text-decoration: none;
            border-radius: 10px;
        }

        .edit-back-btn:hover {
            background: #515b32;
            color: white;
        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>

<section class="search-section">

    <h2><?= $tEdit['title'] ?></h2>

    <?php if ($isSold): ?>

        <div class="edit-sold-box">

            <div class="edit-sold-message">

                <?= $tEdit['sold'] ?>

            </div>

            <a href="car_detail.php?id=<?= $id ?>&lang=<?= urlencode($lang) ?>"
               class="edit-back-btn">

                <?= $tEdit['back'] ?>

            </a>

        </div>

    <?php else: ?>

        <?php if ($message !== ""): ?>

            <p>
                <?= htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>

        <?php endif; ?>

        <form method="POST"
              class="search-box"
              style="flex-direction: column; max-width: 600px;">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(
                    $_SESSION['edit_car_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

            <input
                type="text"
                name="brand"
                value="<?= htmlspecialchars(
                    $car['brand'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                maxlength="100"
                placeholder="<?= $tEdit['brand'] ?>"
                required
            >

            <input
                type="text"
                name="model"
                value="<?= htmlspecialchars(
                    $car['model'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                maxlength="100"
                placeholder="<?= $tEdit['model'] ?>"
                required
            >

            <input
                type="number"
                name="year"
                value="<?= (int)$car['year'] ?>"
                min="1990"
                max="2026"
                required
            >

            <input
                type="number"
                name="price"
                step="0.01"
                value="<?= htmlspecialchars(
                    (string)$car['price'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                min="1"
                required
            >

            <input
                type="text"
                name="city"
                value="<?= htmlspecialchars(
                    $car['city'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                maxlength="100"
                placeholder="<?= $tEdit['city'] ?>"
                required
            >

            <input
                type="text"
                name="image"
                value="<?= htmlspecialchars(
                    $car['image'] ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                placeholder="<?= $tEdit['image_placeholder'] ?>"
            >

            <textarea
                name="description"
                rows="5"
                placeholder="<?= $tEdit['description'] ?>"
            ><?= htmlspecialchars(
                $car['description'] ?? '',
                ENT_QUOTES,
                'UTF-8'
            ) ?></textarea>

            <button type="submit">

                <?= $tEdit['save'] ?>

            </button>

        </form>

    <?php endif; ?>

</section>

<?php include 'footer.php'; ?>

</body>
</html>