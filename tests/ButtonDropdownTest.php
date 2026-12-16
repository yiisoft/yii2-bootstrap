<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap;

use PHPUnit\Framework\Attributes\Group;
use yii\bootstrap\ButtonDropdown;

#[Group('bootstrap')]
final class ButtonDropdownTest extends TestCase
{
    public function testContainerOptions(): void
    {
        $containerClass = 'dropup';

        ButtonDropdown::$counter = 0;
        $out = ButtonDropdown::widget([
            'containerOptions' => [
                'class' => $containerClass,
            ],
            'label' => 'Action',
            'dropdown' => [
                'items' => [
                    ['label' => 'DropdownA', 'url' => '/'],
                    ['label' => 'DropdownB', 'url' => '#'],
                ],
            ],
        ]);

        $this->assertStringContainsString("$containerClass btn-group", $out);
    }

    public function testSplitLink(): void
    {
        $html = ButtonDropdown::widget([
            'id' => 'actions',
            'tagName' => 'a',
            'label' => 'Save',
            'split' => true,
            'options' => ['href' => ['/site/save']],
        ]);
        $this->assertStringContainsString('href="/index.php?r=site%2Fsave">Save</a>', $html);
        $this->assertStringContainsString('<button id="actions"', $html);
        $this->assertStringContainsString('data-toggle="dropdown"><span class="caret"></span></button>', $html);
    }

    public function testDefaultLinkTarget(): void
    {
        $this->assertStringContainsString('href="#"', ButtonDropdown::widget(['tagName' => 'a']));
    }
}
