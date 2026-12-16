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
use yii\bootstrap\Carousel;

#[Group('bootstrap')]
final class CarouselTest extends TestCase
{
    public function testSlidesAndControls(): void
    {
        $html = Carousel::widget([
            'id' => 'gallery',
            'items' => ['First', ['content' => 'Second', 'caption' => 'Details']],
            'controls' => ['Back', 'Forward'],
        ]);
        $this->assertStringContainsString('<li class="active" data-target="#gallery" data-slide-to="0">', $html);
        $this->assertStringContainsString('<div class="item active">First', $html);
        $this->assertStringContainsString('<div class="item">Second', $html);
        $this->assertStringContainsString('<div class="carousel-caption">Details</div>', $html);
        $this->assertStringContainsString('href="#gallery" data-slide="prev">Back</a>', $html);
        $this->assertStringContainsString('href="#gallery" data-slide="next">Forward</a>', $html);
    }

    public function testHiddenNavigation(): void
    {
        $html = Carousel::widget(['items' => ['Slide'], 'controls' => false, 'showIndicators' => false]);
        $this->assertStringContainsString('Slide', $html);
        $this->assertStringNotContainsString('carousel-control', $html);
        $this->assertStringNotContainsString('carousel-indicators', $html);
    }

    public function testMissingContent(): void
    {
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage('The "content" option is required.');
        Carousel::widget(['items' => [[]]]);
    }

    public function testIncompleteControls(): void
    {
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage('The "controls" property must be either false or an array of two elements.');
        Carousel::widget(['controls' => ['Back']]);
    }
}
