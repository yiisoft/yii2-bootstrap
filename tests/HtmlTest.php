<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use yii\base\DynamicModel;
use yii\bootstrap\Html;

#[Group('bootstrap')]
final class HtmlTest extends TestCase
{
    /**
     * @return list<array{string, array<string, mixed>, string}>
     */
    public static function dataProviderIcon(): array
    {
        return [
            [
                'star',
                [],
                '<span class="glyphicon glyphicon-star"></span>',
            ],
            [
                'star',
                [
                    'tag' => 'i',
                    'prefix' => 'my-icon icon-',
                ],
                '<i class="my-icon icon-star"></i>',
            ],
        ];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('dataProviderIcon')]
    public function testIcon(string $name, array $options, string $expectedHtml): void
    {
        $this->assertEquals($expectedHtml, Html::icon($name, $options));
    }

    /**
     * @return list<array{string|int|float, array<string, mixed>, string}>
     */
    public static function dataProviderStaticControl(): array
    {
        return [
            [
                42,
                [],
                '<p class="form-control-static">42</p>'
            ],
            [
                3.14,
                ['encode' => false],
                '<p class="form-control-static">3.14</p>'
            ],
            [
                'foo',
                [],
                '<p class="form-control-static">foo</p>'
            ],
            [
                '<html>',
                [],
                '<p class="form-control-static">&lt;html&gt;</p>'
            ],
            [
                '<html></html>',
                [
                    'encode' => false
                ],
                '<p class="form-control-static"><html></html></p>'
            ],
        ];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('dataProviderStaticControl')]
    public function testStaticControl(string|int|float $value, array $options, string $expectedHtml): void
    {
        $this->assertEquals($expectedHtml, Html::staticControl($value, $options));
    }

    public function testRadioList(): void
    {
        $this->assertEquals('<div></div>', Html::radioList('test'));

        $dataItems = [
            'value1' => 'text1',
            'value2' => 'text2',
        ];

        $expected = <<<'EOD'
<div><div class="radio"><label><input type="radio" name="test" value="value1"> text1</label></div>
<div class="radio"><label><input type="radio" name="test" value="value2" checked> text2</label></div></div>
EOD;
        self::assertStringEqualsStringIgnoringLineEndings($expected, Html::radioList('test', ['value2'], $dataItems));

        $expected = <<<'EOD'
<div>0<label>text1 <input type="radio" name="test" value="value1"></label>
1<label>text2 <input type="radio" name="test" value="value2" checked></label></div>
EOD;
        self::assertStringEqualsStringIgnoringLineEndings($expected, Html::radioList('test', ['value2'], $dataItems, [
            'item' => function ($index, $label, $name, $checked, $value) {
                return $index . Html::label($label . ' ' . Html::radio($name, $checked, ['value' => $value]));
            },
        ]));

        $expected = <<<'EOD'
<div><div class="radio"><label><input type="radio" name="test" value="value"> label&amp;</label></div></div>
EOD;
        self::assertStringEqualsStringIgnoringLineEndings($expected, Html::radioList('test', [], ['value' => 'label&']));

        $expected = <<<'EOD'
<div><div class="radio"><label><input type="radio" name="test" value="value"> label&</label></div></div>
EOD;
        self::assertStringEqualsStringIgnoringLineEndings($expected, Html::radioList('test', [], ['value' => 'label&'], ['encode' => false]));
    }

    public function testCheckboxList(): void
    {
        $this->assertEquals('<div></div>', Html::checkboxList('test'));

        $dataItems = [
            'value1' => 'text1',
            'value2' => 'text2',
        ];

        $expected = <<<'EOD'
<div><div class="checkbox"><label><input type="checkbox" name="test[]" value="value1"> text1</label></div>
<div class="checkbox"><label><input type="checkbox" name="test[]" value="value2" checked> text2</label></div></div>
EOD;
        self::assertStringEqualsStringIgnoringLineEndings($expected, Html::checkboxList('test', ['value2'], $dataItems));

        $expected = <<<'EOD'
<div>0<label>text1 <input type="checkbox" name="test[]" value="value1"></label>
1<label>text2 <input type="checkbox" name="test[]" value="value2" checked></label></div>
EOD;
        self::assertStringEqualsStringIgnoringLineEndings($expected, Html::checkboxList('test', ['value2'], $dataItems, [
            'item' => function ($index, $label, $name, $checked, $value) {
                return $index . Html::label($label . ' ' . Html::checkbox($name, $checked, ['value' => $value]));
            },
        ]));

        $expected = <<<'EOD'
<div><div class="checkbox"><label><input type="checkbox" name="test[]" value="value" checked> label&amp;</label></div></div>
EOD;
        self::assertStringEqualsStringIgnoringLineEndings($expected, Html::checkboxList('test', 'value', ['value' => 'label&']));

        $expected = <<<'EOD'
<div><div class="checkbox"><label><input type="checkbox" name="test[]" value="value" checked> label&</label></div></div>
EOD;
        self::assertStringEqualsStringIgnoringLineEndings($expected, Html::checkboxList('test', 'value', ['value' => 'label&'], ['encode' => false]));
    }

    public function testError(): void
    {
        $model = new DynamicModel();
        $model->addError('foo', 'Some error message.');

        $this->assertEquals('<p class="help-block help-block-error">Some error message.</p>', Html::error($model, 'foo'));
        $this->assertEquals('<p class="custom-class">Some error message.</p>', Html::error($model, 'foo', ['class' => 'custom-class']));
        $this->assertEquals('<p>Some error message.</p>', Html::error($model, 'foo', ['class' => null]));
        $this->assertEquals('<div class="help-block help-block-error">Some error message.</div>', Html::error($model, 'foo', ['tag' => 'div']));
    }
}
