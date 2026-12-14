<?php

declare(strict_types=1);

namespace app\widgets;

use Yii;
use yii\bootstrap5\Alert as BootstrapAlert;

/**
 * Alert widget renders a message from session flash. All flash messages are displayed
 * in the sequence they were assigned using setFlash. You can set message as following:
 *
 * ```php
 * Yii::$app->session->setFlash('error', 'This is the message');
 * Yii::$app->session->setFlash('success', 'This is the message');
 * Yii::$app->session->setFlash('info', 'This is the message');
 * ```
 *
 * Multiple messages could be set as follows:
 *
 * ```php
 * Yii::$app->session->setFlash('error', ['Error 1', 'Error 2']);
 * ```
 *
 * @author Kartik Visweswaran <kartikv2@gmail.com>
 * @author Alexander Makarov <sam@rmcreative.ru>
 */
class Alert extends \yii\bootstrap5\Widget
{
    /**
     * @var array the alert types configuration for the flash messages.
     * This array is setup as $key => $value, where:
     * - key: the name of the session flash variable
     * - value: the bootstrap alert type (i.e. danger, success, info, warning)
     */
    public array $alertTypes = [
        'error'   => 'alert-danger',
        'danger'  => 'alert-danger',
        'success' => 'alert-success',
        'info'    => 'alert-info',
        'warning' => 'alert-warning'
    ];
    /**
     * @var array<string, string>
     */
    private array $iconMap = [
        'error'   => 'fa-circle-exclamation',
        'danger'  => 'fa-circle-exclamation',
        'success' => 'fa-circle-check',
        'info'    => 'fa-circle-info',
        'warning' => 'fa-triangle-exclamation',
    ];
    /**
     * @var array the options for rendering the close button tag.
     * Array will be passed to [[\yii\bootstrap\Alert::closeButton]].
     */
    public array $closeButton = [];
    /**
     * {@inheritdoc}
     */
    public function run(): void
    {
        $session = Yii::$app->session;

        if (!$session->getIsActive() && !$session->getHasSessionId()) {
            return;
        }

        $appendClass = isset($this->options['class']) ? ' ' . $this->options['class'] : '';
        $toneMap = [
            'error'   => 'danger',
            'danger'  => 'danger',
            'success' => 'success',
            'info'    => 'info',
            'warning' => 'warning',
        ];

        foreach (array_keys($this->alertTypes) as $type) {
            $flash = $session->getFlash($type);

            foreach ((array) $flash as $i => $message) {
                $icon = $this->iconMap[$type] ?? 'fa-circle-info';
                $tone = $toneMap[$type] ?? 'info';
                echo BootstrapAlert::widget(
                    [
                        'body' => '<i class="fa-solid ' . $icon . '" aria-hidden="true"></i><span>' . $message . '</span>',
                        'closeButton' => $this->closeButton,
                        'options' => [
                            ...$this->options,
                            'id' => $this->getId() . '-' . $type . '-' . $i,
                            'class' => $this->alertTypes[$type] . ' fx-flash fx-flash-' . $tone . $appendClass
                        ],
                    ],
                );
            }

            $session->removeFlash($type);
        }
    }
}
