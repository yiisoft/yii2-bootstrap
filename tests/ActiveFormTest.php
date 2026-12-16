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
use yii\bootstrap\ActiveForm;

#[Group('bootstrap')]
final class ActiveFormTest extends TestCase
{
    #[\Override]
    protected function setUp(): void
    {
        // dirty way to have Request object not throwing exception when running testFormNoRoleAttribute()
        $_SERVER['REQUEST_URI'] = 'index.php';

        parent::setUp();
    }

    /**
     * Fixes #196
     */
    public function testFormNoRoleAttribute(): void
    {
        $form = ActiveForm::widget();

        $this->assertStringNotContainsString('role="form"', $form);
    }

    public function testInvalidLayout(): void
    {
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage('Invalid layout type: unknown');
        ActiveForm::widget(['layout' => 'unknown']);
    }
}
