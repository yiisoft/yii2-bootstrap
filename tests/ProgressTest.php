<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap;

use PHPUnit\Framework\Attributes\Group;
use yii\base\InvalidConfigException;
use yii\bootstrap\Progress;

#[Group('bootstrap')]
final class ProgressTest extends TestCase
{
    public function testSingleBar(): void
    {
        $html = Progress::widget(['percent' => 35, 'label' => 'Uploaded']);
        $this->assertStringContainsString('class="progress-bar"', $html);
        $this->assertStringContainsString('role="progressbar"', $html);
        $this->assertStringContainsString('aria-valuenow="35"', $html);
        $this->assertStringContainsString('style="width:35%"', $html);
        $this->assertStringContainsString('Uploaded<span class="sr-only">35% Complete</span>', $html);
    }

    public function testStackedBars(): void
    {
        $html = Progress::widget(['bars' => [
            ['percent' => 20, 'label' => 'Done', 'options' => ['class' => 'progress-bar-success']],
            ['percent' => 30],
        ]]);
        $this->assertSame(2, substr_count($html, 'role="progressbar"'));
        $this->assertStringContainsString('progress-bar-success', $html);
        $this->assertStringContainsString('Done<span class="sr-only">20% Complete</span>', $html);
        $this->assertStringContainsString('style="width:30%"', $html);
    }

    public function testMissingPercent(): void
    {
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage("The 'percent' option is required.");
        Progress::widget(['bars' => [[]]]);
    }

    public function testDefaultBarWithoutLabel(): void
    {
        self::assertStringContainsString('style="width:0%"><span class="sr-only">0% Complete</span>', Progress::widget());
    }
}
