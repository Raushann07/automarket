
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
$registerTexts = [
    'kz' => [
        'title' => 'Тіркелу',
        'intro' => 'AutoMarket платформасына тіркеліп, өзіңізге қажетті автокөлікті табыңыз.',
        'security' => 'Қауіпсіздік қатесі! Сұраныс қабылданбады.',
        'required' => 'Барлық өрісті толтырыңыз.',
        'name_error' => 'Аты-жөніңіз кемінде 2 таңбадан тұруы керек.',
        'email_error' => 'Email мекенжайын дұрыс енгізіңіз.',
        'password_error' => 'Құпиясөз кемінде 8 таңба болуы керек.',
        'confirm_error' => 'Құпиясөздер сәйкес келмейді.',
        'exists' => 'Бұл email бұрын тіркелген.',
        'success' => 'Тіркелу сәтті аяқталды! Енді жүйеге кіре аласыз.',
        'register_error' => 'Тіркелу кезінде қате пайда болды.',
        'name' => 'Аты-жөніңіз',
        'name_placeholder' => 'Атыңызды енгізіңіз',
        'email' => 'Email',
        'password' => 'Құпиясөз',
        'password_placeholder' => 'Кемінде 8 таңба',
        'confirm' => 'Құпиясөзді қайталаңыз',
        'confirm_placeholder' => 'Құпиясөзді қайталаңыз',
        'button' => 'Тіркелу',
        'account' => 'Аккаунтыңыз бар ма?',
        'login' => 'Жүйеге кіру'
    ],

    'ru' => [
        'title' => 'Регистрация',
        'intro' => 'Зарегистрируйтесь на платформе AutoMarket и найдите подходящий для себя автомобиль.',
        'security' => 'Ошибка безопасности! Запрос отклонён.',
        'required' => 'Заполните все поля.',
        'name_error' => 'Имя должно содержать не менее 2 символов.',
        'email_error' => 'Введите корректный адрес Email.',
        'password_error' => 'Пароль должен содержать не менее 8 символов.',
        'confirm_error' => 'Пароли не совпадают.',
        'exists' => 'Этот Email уже зарегистрирован.',
        'success' => 'Регистрация успешно завершена! Теперь вы можете войти в систему.',
        'register_error' => 'Произошла ошибка при регистрации.',
        'name' => 'Ваше имя',
        'name_placeholder' => 'Введите ваше имя',
        'email' => 'Email',
        'password' => 'Пароль',
        'password_placeholder' => 'Минимум 8 символов',
        'confirm' => 'Повторите пароль',
        'confirm_placeholder' => 'Повторите пароль',
        'button' => 'Зарегистрироваться',
        'account' => 'Уже есть аккаунт?',
        'login' => 'Войти в систему'
    ],

    'en' => [
        'title' => 'Registration',
        'intro' => 'Register on the AutoMarket platform and find the car you need.',
        'security' => 'Security error! Request rejected.',
        'required' => 'Please fill in all fields.',
        'name_error' => 'Your name must contain at least 2 characters.',
        'email_error' => 'Please enter a valid Email address.',
        'password_error' => 'Password must contain at least 8 characters.',
        'confirm_error' => 'Passwords do not match.',
        'exists' => 'This email is already registered.',
        'success' => 'Registration completed successfully! You can now log in.',
        'register_error' => 'An error occurred during registration.',
        'name' => 'Full name',
        'name_placeholder' => 'Enter your name',
        'email' => 'Email',
        'password' => 'Password',
        'password_placeholder' => 'At least 8 characters',
        'confirm' => 'Confirm password',
        'confirm_placeholder' => 'Repeat your password',
        'button' => 'Register',
        'account' => 'Already have an account?',
        'login' => 'Log in'
    ]
];

$tRegister = $registerTexts[$lang];

require_once 'db.php';

if (empty($_SESSION['register_token'])) {
    $_SESSION['register_token'] = bin2hex(random_bytes(32));
}

$message = "";
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (
        !isset($_SESSION['register_token']) ||
        !hash_equals($_SESSION['register_token'], $token)
    ) {
        die($tRegister['security']);
    }

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if ($name === "" || $email === "" ||
        $password === "" || $confirm === "") {

        $message = $tRegister['required'];

    } elseif (strlen($name) < 2) {
        $message = $tRegister['name_error'];

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = $tRegister['email_error'];

    } elseif (strlen($password) < 8) {
        $message = $tRegister['password_error'];

    } elseif ($password !== $confirm) {
        $message = $tRegister['confirm_error'];

    } else {
        try {
            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );
            $check->execute([$email]);

            if ($check->fetch()) {
                $message = $tRegister['exists'];

            } else {
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "INSERT INTO users (name, email, password)
                        VALUES (?, ?, ?)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $name,
                    $email,
                    $hashedPassword
                ]);

                $message = $tRegister['success'];

                $name = "";
                $email = "";
            }

        } catch (PDOException $e) {
            $message = $tRegister['register_error'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($htmlLang, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tRegister['title'] ?> | AutoMarket</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .container {
            max-width: 500px;
            margin: 45px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px #0000000d;
        }

        .container h1 {
            margin-bottom: 10px;
        }

        .intro {
            color: #788394;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        .container label {
            display: block;
            margin-top: 17px;
            font-weight: bold;
            font-size: 14px;
        }

        .container input {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: 1px solid #dfe3e9;
            border-radius: 7px;
            font-size: 15px;
        }

        .container button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            border: none;
            border-radius: 7px;
            background: #ed4d3d;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .container button:hover {
            background: #d93d30;
        }

        .message {
            padding: 12px;
            background: #fff0ec;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .bottom {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
        }

        .bottom a {
            color: #ed4d3d;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="container">
    <h1><?= $tRegister['title'] ?></h1>

    <p class="intro">
        <?= $tRegister['intro'] ?>
    </p>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="register.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['register_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <label><?= $tRegister['name'] ?></label>
        <input
            type="text"
            name="name"
            placeholder="<?= $tRegister['name_placeholder'] ?>"
            value="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>"
            autocomplete="name"
            required
            minlength="2"
        >

        <label><?= $tRegister['email'] ?></label>
        <input
            type="email"
            name="email"
            placeholder="name@example.com"
            value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"
            autocomplete="email"
            required
        >

        <label><?= $tRegister['password'] ?></label>
        <input
            type="password"
            name="password"
            placeholder="<?= $tRegister['password_placeholder'] ?>"
            autocomplete="new-password"
            minlength="8"
            required
        >

        <label><?= $tRegister['confirm'] ?></label>
        <input
            type="password"
            name="confirm_password"
            placeholder="<?= $tRegister['confirm_placeholder'] ?>"
            autocomplete="new-password"
            minlength="8"
            required
        >

        <button type="submit"><?= $tRegister['button'] ?></button>
    </form>

    <p class="bottom">
        <?= $tRegister['account'] ?>
        <a href="login.php?lang=<?= urlencode($lang) ?>"><?= $tRegister['login'] ?></a>
    </p>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
