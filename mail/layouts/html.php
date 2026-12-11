<?php

use yii\helpers\Html;

/** @var \yii\web\View $this view component instance */
/** @var \yii\mail\MessageInterface $message the message being composed */
/** @var string $content main view render result */
?>
<?php $this->beginPage() ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=<?= Yii::$app->charset ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= Html::encode($this->title ?: Yii::$app->name) ?></title>
    <?php $this->head() ?>
</head>
<body style="margin:0;padding:0;background-color:#f8f7fc;color:#1b1b3a;font-family:'Plus Jakarta Sans','Segoe UI',Arial,sans-serif;font-size:15px;line-height:1.6;">
<?php $this->beginBody() ?>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f8f7fc;padding:32px 16px;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background-color:#ffffff;border:1px solid #e8e6f0;border-radius:18px;overflow:hidden;">
                <tr>
                    <td style="background-color:#5b3fd9;padding:18px 24px;color:#ffffff;font-size:16px;font-weight:700;letter-spacing:-0.01em;">
                        <?= Html::encode(Yii::$app->name) ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px 24px;color:#1b1b3a;font-size:15px;line-height:1.6;">
                        <?= $content ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 24px;background-color:#f8f7fc;border-top:1px solid #e8e6f0;color:#6b6a80;font-size:12px;">
                        Sent by <?= Html::encode(Yii::$app->name) ?>. If you did not expect this message, you can safely ignore it.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
