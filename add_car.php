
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
        'title' => 'Жаңа көлік жариялау',
        'brand' => 'Көлік маркасы',
        'choose_brand' => 'Марка таңдаңыз',
        'model' => 'Көлік моделі',
        'choose_model' => 'Алдымен марканы таңдаңыз',
        'choose_model2' => 'Модель таңдаңыз',
        'year' => 'Шыққан жылы',
        'price' => 'Бағасы (₸)',
        'city' => 'Қала',
        'city_placeholder' => 'Алматы',
        'description' => 'Көлік туралы ақпарат',
        'description_placeholder' => 'Көлік жағдайы және қосымша ақпарат...',
        'image' => 'Көлік суреті',
        'image_alt' => 'Көлік суреті',
        'image_info' => 'JPG, PNG немесе WEBP. Максимум 5 МБ.',
        'publish' => 'Көлікті жариялау',
        'photo_ready' => 'Дайын көлік суреті көрсетілді.',
        'photo_upload' => 'Бұл модельге дайын сурет жоқ. Суретін жүктеңіз.',
        'photo_missing' => 'Сурет табылмады. Файл атауын тексеріңіз.',
        'token_error' => 'Қате сұраныс. Бетті жаңартыңыз.',
        'model_error' => 'Көлік маркасын немесе моделін дұрыс таңдаңыз.',
        'data_error' => 'Мәліметтерді дұрыс толтырыңыз.',
        'photo_error' => 'Бұл модельге сурет жүктеңіз.',
        'size_error' => 'Сурет көлемі 5 МБ-тан аспауы керек.',
        'not_image' => 'Жүктелген файл сурет емес.',
        'format_error' => 'Тек JPG, PNG немесе WEBP суреттерін жүктеңіз.',
        'upload_error' => 'Суретті серверге жүктеу мүмкін болмады.',
        'success' => 'Көлік сәтті жарияланды!',
        'general_error' => 'Қате пайда болды. Қайта көріңіз.',
        'photo_not_found' => 'Сурет серверден табылмады: '
    ],

    'ru' => [
        'title' => 'Опубликовать автомобиль',
        'brand' => 'Марка автомобиля',
        'choose_brand' => 'Выберите марку',
        'model' => 'Модель автомобиля',
        'choose_model' => 'Сначала выберите марку',
        'choose_model2' => 'Выберите модель',
        'year' => 'Год выпуска',
        'price' => 'Цена (₸)',
        'city' => 'Город',
        'city_placeholder' => 'Алматы',
        'description' => 'Информация об автомобиле',
        'description_placeholder' => 'Состояние автомобиля и дополнительная информация...',
        'image' => 'Фото автомобиля',
        'image_alt' => 'Фото автомобиля',
        'image_info' => 'JPG, PNG или WEBP. Максимум 5 МБ.',
        'publish' => 'Опубликовать автомобиль',
        'photo_ready' => 'Готовое фото автомобиля отображено.',
        'photo_upload' => 'Для этой модели нет готового фото. Загрузите изображение.',
        'photo_missing' => 'Фото не найдено. Проверьте имя файла.',
        'token_error' => 'Неверный запрос. Обновите страницу.',
        'model_error' => 'Выберите правильную марку или модель автомобиля.',
        'data_error' => 'Заполните данные правильно.',
        'photo_error' => 'Загрузите фото для этой модели.',
        'size_error' => 'Размер изображения не должен превышать 5 МБ.',
        'not_image' => 'Загруженный файл не является изображением.',
        'format_error' => 'Загрузите изображение только в формате JPG, PNG или WEBP.',
        'upload_error' => 'Не удалось загрузить фото на сервер.',
        'success' => 'Автомобиль успешно опубликован!',
        'general_error' => 'Произошла ошибка. Попробуйте ещё раз.',
        'photo_not_found' => 'Фото не найдено на сервере: '
    ],

    'en' => [
        'title' => 'Publish a new car',
        'brand' => 'Car brand',
        'choose_brand' => 'Choose a brand',
        'model' => 'Car model',
        'choose_model' => 'Choose a brand first',
        'choose_model2' => 'Choose a model',
        'year' => 'Year',
        'price' => 'Price (₸)',
        'city' => 'City',
        'city_placeholder' => 'Almaty',
        'description' => 'Car description',
        'description_placeholder' => 'Car condition and additional information...',
        'image' => 'Car photo',
        'image_alt' => 'Car photo',
        'image_info' => 'JPG, PNG or WEBP. Maximum 5 MB.',
        'publish' => 'Publish car',
        'photo_ready' => 'The ready car photo is displayed.',
        'photo_upload' => 'No ready photo for this model. Please upload an image.',
        'photo_missing' => 'Photo not found. Check the file name.',
        'token_error' => 'Invalid request. Refresh the page.',
        'model_error' => 'Choose a valid car brand and model.',
        'data_error' => 'Please enter the information correctly.',
        'photo_error' => 'Please upload a photo for this model.',
        'size_error' => 'The image must not exceed 5 MB.',
        'not_image' => 'The uploaded file is not an image.',
        'format_error' => 'Only JPG, PNG or WEBP images are allowed.',
        'upload_error' => 'Could not upload the image to the server.',
        'success' => 'Car successfully published!',
        'general_error' => 'An error occurred. Please try again.',
        'photo_not_found' => 'Photo not found on server: '
    ]
];

$tAdd = $texts[$lang];

// Кіруді тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$message = "";
$messageType = "";

if (empty($_SESSION['add_car_token'])) {
    $_SESSION['add_car_token'] = bin2hex(random_bytes(32));
}

// Көлік маркалары мен модельдері
$carModels = [
    "BMW" => [
        "3 Series", "5 Series", "7 Series",
        "X3", "X5", "X6", "X7", "M5"
    ],

    "Mercedes-Benz" => [
        "C-Class", "E-Class", "S-Class",
        "GLC", "GLE", "GLS", "G-Class"
    ],

    "Toyota" => [
        "Camry", "Land Cruiser 200",
        "Land Cruiser 300", "RAV4", "Prado",
        "Hilux", "Highlander"
    ],

    "Volkswagen" => [
        "Polo", "Jetta", "Passat",
        "Tiguan", "Touareg", "Golf"
    ]
];

// Дайын көлік суреттері
// Бұрынғы сурет жолдары сақталды
$carImages = [
    "BMW" => [
        "3 Series" => "uploads/cars/BMW-3-Series.jpg",
        "5 Series" => "uploads/cars/BMW-5-Series.jpg",
        "7 Series" => "uploads/cars/BMW-7-Series.jpg",
        "X3" => "uploads/cars/BMW-X3.jpg",
        "X5" => "uploads/cars/BMW-X5.jpg",
        "X6" => "uploads/cars/BMW-X6.jpg",
        "X7" => "uploads/cars/BMW-X7.jpg",
        "M5" => "uploads/cars/BMW-M5.jpg"
    ],

    "Mercedes-Benz" => [
        "C-Class" => "uploads/cars/Mercedes-C-Class.jpg",
        "E-Class" => "uploads/cars/Mercedes-E-Class.jpg",
        "S-Class" => "uploads/cars/Mercedes-S-Class.jpg",
        "GLC" => "uploads/cars/Mercedes-GLC.jpg",
        "GLE" => "uploads/cars/Mercedes-GLE.jpg",
        "GLS" => "uploads/cars/Mercedes-GLS.jpg",
        "G-Class" => "uploads/cars/Mercedes-G-Class.jpg"
    ],

    "Toyota" => [
        "Camry" => "uploads/cars/Toyota-Camry.jpg",
        "Land Cruiser 200" => "uploads/cars/Toyota-Land-Cruiser-200.jpg",
        "Land Cruiser 300" => "uploads/cars/Toyota-Land-Cruiser-300.jpg",
        "RAV4" => "uploads/cars/Toyota-RAV4.jpg",
        "Prado" => "uploads/cars/Toyota-Prado.jpg",
        "Hilux" => "uploads/cars/Toyota-Hilux.jpg",
        "Highlander" => "uploads/cars/Toyota-Highlander.jpg"
    ],

    "Volkswagen" => [
        "Polo" => "uploads/cars/Volkswagen-Polo.jpg",
        "Jetta" => "uploads/cars/Volkswagen-Jetta.jpg",
        "Passat" => "uploads/cars/Volkswagen-Passat.jpg",
        "Tiguan" => "uploads/cars/Volkswagen-Tiguan.jpg",
        "Touareg" => "uploads/cars/Volkswagen-Touareg.jpg",
        "Golf" => "uploads/cars/Volkswagen-Golf.jpg"
    ]
];

// Көлікті жариялау
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $brand = trim($_POST["brand"] ?? "");
    $model = trim($_POST["model"] ?? "");
    $year = (int)($_POST["year"] ?? 0);
    $price = (float)($_POST["price"] ?? 0);
    $city = trim($_POST["city"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $token = $_POST["token"] ?? "";

    if (
        !isset($_SESSION['add_car_token']) ||
        !hash_equals($_SESSION['add_car_token'], $token)
    ) {
        $message = $tAdd['token_error'];
        $messageType = "error";

    } elseif (
        !isset($carModels[$brand]) ||
        !in_array($model, $carModels[$brand], true)
    ) {
        $message = $tAdd['model_error'];
        $messageType = "error";

    } elseif (
        $year < 1990 || $year > 2026 ||
        $price <= 0 ||
        $city === ""
    ) {
        $message = $tAdd['data_error'];
        $messageType = "error";

    } else {

        $image = "";

        // Дайын суретті тексеру
        if (isset($carImages[$brand][$model])) {

            $image = $carImages[$brand][$model];

            // Интернеттегі сурет сілтемесі болса
            if (filter_var($image, FILTER_VALIDATE_URL)) {
                $scheme = strtolower(parse_url($image, PHP_URL_SCHEME));

                if (!in_array($scheme, ['http', 'https'], true)) {
                    $message = $tAdd['photo_missing'];
                    $messageType = "error";
                }
            } else {
                // Сервердегі сурет файлы болса
                $imagePath = __DIR__ . "/" . $image;

                if (!is_file($imagePath)) {
                    $message = $tAdd['photo_not_found'] . basename($image);
                    $messageType = "error";
                }
            }

        } else {

            // Қолданушы сурет жүктесе
            if (
                !isset($_FILES["image"]) ||
                $_FILES["image"]["error"] !== UPLOAD_ERR_OK
            ) {
                $message = $tAdd['photo_error'];
                $messageType = "error";

            } elseif ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
                $message = $tAdd['size_error'];
                $messageType = "error";

            } else {

                $tmpFile = $_FILES["image"]["tmp_name"];
                $imageInfo = @getimagesize($tmpFile);

                if ($imageInfo === false) {
                    $message = $tAdd['not_image'];
                    $messageType = "error";

                } else {

                    $extensions = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/webp" => "webp"
                    ];

                    $mime = $imageInfo["mime"];

                    if (!isset($extensions[$mime])) {
                        $message = $tAdd['format_error'];
                        $messageType = "error";

                    } else {

                        $uploadDir = __DIR__ . "/uploads/cars/";

                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }

                        $fileName = bin2hex(random_bytes(12))
                            . "." . $extensions[$mime];

                        if (move_uploaded_file(
                            $tmpFile,
                            $uploadDir . $fileName
                        )) {
                            $image = "uploads/cars/" . $fileName;
                        } else {
                            $message = $tAdd['upload_error'];
                            $messageType = "error";
                        }
                    }
                }
            }
        }

        // Базаға сақтау
        if ($message === "") {
            try {
                $sql = "INSERT INTO cars
                    (user_id, brand, model, year, price, city, image, description)
                    VALUES
                    (:user_id, :brand, :model, :year, :price, :city, :image, :description)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ":user_id" => $_SESSION["user_id"],
                    ":brand" => $brand,
                    ":model" => $model,
                    ":year" => $year,
                    ":price" => $price,
                    ":city" => $city,
                    ":image" => $image,
                    ":description" => $description
                ]);

                $message = $tAdd['success'];
                $messageType = "success";

                $_SESSION['add_car_token'] = bin2hex(random_bytes(32));

            } catch (PDOException $e) {
                $message = $tAdd['general_error'];
                $messageType = "error";
            }
        }
    }
}

include 'header.php';
?>

<style>
.add-car-container {
    max-width: 750px;
    margin: 35px auto;
    padding: 30px;
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.06);
}

.add-car-container h2 {
    color: #343a29;
    margin-bottom: 25px;
}

.add-car-container label {
    display: block;
    margin: 16px 0 7px;
    color: #343a29;
    font-weight: 600;
}

.add-car-container input,
.add-car-container select,
.add-car-container textarea {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #dfe3d5;
    border-radius: 12px;
    font-size: 15px;
    box-sizing: border-box;
    background: #fff;
}

.add-car-container input:focus,
.add-car-container select:focus,
.add-car-container textarea:focus {
    outline: none;
    border-color: #697343;
}

.add-car-container button {
    width: 100%;
    margin-top: 22px;
    padding: 15px;
    border: none;
    border-radius: 13px;
    background: #697343;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

.add-car-container button:hover {
    background: #515b32;
}

#carPreview {
    display: none;
    width: 100%;
    max-height: 300px;
    object-fit: contain;
    margin-top: 15px;
    border-radius: 14px;
    background: #f5f6f0;
}

.message {
    padding: 13px;
    border-radius: 12px;
    margin-bottom: 18px;
}

.success {
    background: #edf0e3;
    color: #515b32;
}

.error {
    background: #fff0ee;
    color: #b33b30;
}
</style>

<div class="add-car-container">

    <h2><?= htmlspecialchars($tAdd['title']) ?></h2>

    <?php if ($message !== ""): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input
            type="hidden"
            name="token"
            value="<?= htmlspecialchars($_SESSION['add_car_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <input type="hidden" name="lang" value="<?= htmlspecialchars($lang) ?>">

        <label><?= htmlspecialchars($tAdd['brand']) ?></label>

        <select name="brand" id="brand" required>
            <option value=""><?= htmlspecialchars($tAdd['choose_brand']) ?></option>

            <?php foreach ($carModels as $brandName => $models): ?>
                <option value="<?= htmlspecialchars($brandName) ?>">
                    <?= htmlspecialchars($brandName) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label><?= htmlspecialchars($tAdd['model']) ?></label>

        <select name="model" id="model" required disabled>
            <option value=""><?= htmlspecialchars($tAdd['choose_model']) ?></option>
        </select>

        <img id="carPreview" alt="<?= htmlspecialchars($tAdd['image_alt']) ?>">

        <p id="imageMessage" style="color:#697343; margin-top:12px;"></p>

        <div id="uploadBlock" style="display:none;">
            <label><?= htmlspecialchars($tAdd['image']) ?></label>

            <input
                type="file"
                name="image"
                id="image"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small><?= htmlspecialchars($tAdd['image_info']) ?></small>
        </div>

        <label><?= htmlspecialchars($tAdd['year']) ?></label>

        <input
            type="number"
            name="year"
            min="1990"
            max="2026"
            placeholder="2022"
            required
        >

        <label><?= htmlspecialchars($tAdd['price']) ?></label>

        <input
            type="number"
            name="price"
            min="1"
            step="1"
            placeholder="15000000"
            required
        >

        <label><?= htmlspecialchars($tAdd['city']) ?></label>

        <input
            type="text"
            name="city"
            placeholder="<?= htmlspecialchars($tAdd['city_placeholder']) ?>"
            required
        >

        <label><?= htmlspecialchars($tAdd['description']) ?></label>

        <textarea
            name="description"
            rows="4"
            placeholder="<?= htmlspecialchars($tAdd['description_placeholder']) ?>"
        ></textarea>

        <button type="submit">
            <?= htmlspecialchars($tAdd['publish']) ?>
        </button>

    </form>
</div>

<script>
const carModels = <?= json_encode(
    $carModels,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
) ?>;

const carImages = <?= json_encode(
    $carImages,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
) ?>;

const translations = <?= json_encode(
    [
        'choose_model' => $tAdd['choose_model2'],
        'photo_ready' => $tAdd['photo_ready'],
        'photo_upload' => $tAdd['photo_upload'],
        'photo_missing' => $tAdd['photo_missing']
    ],
    JSON_UNESCAPED_UNICODE
) ?>;

const brandSelect = document.getElementById("brand");
const modelSelect = document.getElementById("model");
const carPreview = document.getElementById("carPreview");
const imageMessage = document.getElementById("imageMessage");
const uploadBlock = document.getElementById("uploadBlock");
const imageInput = document.getElementById("image");

brandSelect.addEventListener("change", function () {

    const brand = this.value;

    modelSelect.innerHTML =
        '<option value="">' + translations.choose_model + '</option>';

    carPreview.style.display = "none";
    imageMessage.textContent = "";
    uploadBlock.style.display = "none";
    imageInput.required = false;
    imageInput.value = "";

    if (!brand || !carModels[brand]) {
        modelSelect.disabled = true;
        return;
    }

    carModels[brand].forEach(function (model) {
        const option = document.createElement("option");
        option.value = model;
        option.textContent = model;
        modelSelect.appendChild(option);
    });

    modelSelect.disabled = false;
});

modelSelect.addEventListener("change", function () {

    const brand = brandSelect.value;
    const model = this.value;

    carPreview.style.display = "none";
    imageMessage.textContent = "";
    uploadBlock.style.display = "none";
    imageInput.required = false;
    imageInput.value = "";

    if (!model) {
        return;
    }

    const photo = carImages[brand]?.[model];

    if (photo) {

        carPreview.src = photo;
        carPreview.style.display = "block";

        carPreview.onload = function () {
            imageMessage.textContent = translations.photo_ready;
        };

        carPreview.onerror = function () {
            carPreview.style.display = "none";
            imageMessage.textContent = translations.photo_missing;
        };

    } else {

        imageMessage.textContent = translations.photo_upload;
        uploadBlock.style.display = "block";
        imageInput.required = true;
    }
});
</script>

<?php include 'footer.php'; ?>
