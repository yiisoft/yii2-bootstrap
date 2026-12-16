<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap;

use PHPUnit\Framework\Attributes\Group;
use yii\bootstrap\Alert;
use yii\web\View;

#[Group('bootstrap')]
final class AlertTest extends TestCase
{
    public function testDismissibleAlertRegistersClientEvent(): void
    {
        $view = new View();
        $html = Alert::widget([
            'view' => $view,
            'id' => 'notice',
            'body' => 'Saved',
            'clientEvents' => ['closed.bs.alert' => 'onClose'],
        ]);
        $this->assertStringContainsString('<div id="notice" class="alert fade in">', $html);
        $this->assertStringContainsString('data-dismiss="alert"', $html);
        $this->assertStringContainsString('&times;</button>', $html);
        $this->assertStringContainsString('Saved', $html);
        $this->assertContains("jQuery('#notice').on('closed.bs.alert', onClose);", $view->js[View::POS_READY]);
    }

    public function testPersistentAlert(): void
    {
        $html = Alert::widget(['closeButton' => false, 'body' => 'Pending']);
        $this->assertStringNotContainsString('<button', $html);
        $this->assertStringContainsString('Pending', $html);
    }
}
