<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap;

use PHPUnit\Framework\Attributes\Group;
use yii\base\Model;
use yii\bootstrap\ToggleButtonGroup;

#[Group('bootstrap')]
final class ToggleButtonGroupTest extends TestCase
{
    public function testCheckbox(): void
    {
        ToggleButtonGroup::$counter = 0;
        $html = ToggleButtonGroup::widget([
            'type' => 'checkbox',
            'model' => new ToggleButtonGroupTestModel(),
            'attribute' => 'value',
            'items' => [
                '1' => 'item 1',
                '2' => 'item 2',
            ],
        ]);

        $expectedHtml = <<<HTML
<input type="hidden" name="ToggleButtonGroupTestModel[value]" value=""><div id="togglebuttongrouptestmodel-value" class="btn-group" data-toggle="buttons"><label class="btn"><input type="checkbox" name="ToggleButtonGroupTestModel[value][]" value="1"> item 1</label>
<label class="btn"><input type="checkbox" name="ToggleButtonGroupTestModel[value][]" value="2"> item 2</label></div>
HTML;
        self::assertStringEqualsStringIgnoringLineEndings($expectedHtml, $html);
    }

    public function testRadio(): void
    {
        ToggleButtonGroup::$counter = 0;
        $html = ToggleButtonGroup::widget([
            'type' => 'radio',
            'model' => new ToggleButtonGroupTestModel(),
            'attribute' => 'value',
            'items' => [
                '1' => 'item 1',
                '2' => 'item 2',
            ],
        ]);

        $expectedHtml = <<<HTML
<input type="hidden" name="ToggleButtonGroupTestModel[value]" value=""><div id="togglebuttongrouptestmodel-value" class="btn-group" data-toggle="buttons"><label class="btn"><input type="radio" name="ToggleButtonGroupTestModel[value]" value="1"> item 1</label>
<label class="btn"><input type="radio" name="ToggleButtonGroupTestModel[value]" value="2"> item 2</label></div>
HTML;
        self::assertStringEqualsStringIgnoringLineEndings($expectedHtml, $html);
    }
}

class ToggleButtonGroupTestModel extends Model
{
    public $value;
}
