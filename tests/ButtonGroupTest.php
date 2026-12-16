<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap;

use PHPUnit\Framework\Attributes\Group;
use yii\bootstrap\Button;
use yii\bootstrap\ButtonGroup;

#[Group('bootstrap')]
final class ButtonGroupTest extends TestCase
{
    public function testContainerOptions(): void
    {
        ButtonGroup::$counter = 0;
        $out = ButtonGroup::widget([
            'buttons' => [
                ['label' => 'button-A'],
                ['label' => 'button-B', 'visible' => true],
                ['label' => 'button-C', 'visible' => false],
                Button::widget(['label' => 'button-D']),
            ],
        ]);

        static::assertStringContainsString('button-A', $out);
        static::assertStringContainsString('button-B', $out);
        static::assertStringContainsString('button-D', $out);
        static::assertStringNotContainsString('button-C', $out);
    }
}
