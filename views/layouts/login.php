<?php
use yii\helpers\Html;

$companyLogo = Yii::$app->params['companyLogo'] ?? '/uploads/logo.png';

$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css');
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title ?: 'Login') ?></title>

    <?php $this->head() ?>

    <style>
        :root {
            --fx-ink: #1b1b3a;
            --fx-muted: #6b6a80;
            --fx-line: #e8e6f0;
            --fx-brand: #5b3fd9;
            --fx-brand-soft: #f1eeff;
            --fx-bg: #f8f7fc;
            --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
        }

        body {
            background: var(--fx-bg);
            color: var(--fx-ink);
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            font-variant-numeric: tabular-nums;
        }

        *:focus-visible {
            outline: 2px solid var(--fx-brand);
            outline-offset: 2px;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
        }

        .login-area {
            width: 100%;
            max-width: 430px;
            border: 1px solid var(--fx-line);
            border-radius: 16px;
            box-shadow: var(--fx-shadow);
            background: #fff;
            overflow: hidden;
        }

        .brand-card {
            background: #fff;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            border-bottom: 1px solid var(--fx-line);
        }

        .brand-logo-wrap {
            flex: 0 0 auto;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 10px;
        }

        .brand-title {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: -.02em;
            color: var(--fx-ink);
        }

        .brand-subtitle {
            margin: 2px 0 0;
            font-size: .8rem;
            color: var(--fx-muted);
        }

        .login-card {
            background: #fff;
            overflow: hidden;
        }

        @media (max-width: 576px) {
            .login-wrapper {
                padding: 25px 12px;
            }
        }
    </style>
</head>

<body>
<?php $this->beginBody() ?>

<div class="login-wrapper">
    <div class="login-area">

        <!-- BRAND CARD -->
        <div class="brand-card">
            <div class="brand-logo-wrap">
                <img src="<?= Html::encode($companyLogo) ?>" alt="<?= Html::encode(Yii::$app->name) ?> logo" class="brand-logo" onerror="this.style.display='none'">
            </div>
            <div>
                <h1 class="brand-title"><?= Html::encode(Yii::$app->name) ?></h1>
                <div class="brand-subtitle">Enterprise Access Portal</div>
            </div>
        </div>

        <!-- LOGIN FORM -->
        <div class="login-card">
            <?= $content ?>
        </div>

    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
