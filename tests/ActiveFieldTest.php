<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap;

use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\Attributes\Group;
use yii\base\DynamicModel;
use yii\bootstrap\ActiveField;
use yii\bootstrap\ActiveForm;
use yiiunit\extensions\bootstrap\data\ExtendedActiveField;

#[Group('bootstrap')]
final class ActiveFieldTest extends TestCase
{
    private readonly ActiveField $activeField;
    private readonly DynamicModel $helperModel;
    private readonly ActiveForm $helperForm;
    private const string ATTRIBUTE_NAME = 'attributeName';

    #[\Override]
    protected function setUp(): void
    {
        // dirty way to have Request object not throwing exception when running testHomeLinkNull()
        $_SERVER['SCRIPT_FILENAME'] = 'index.php';
        $_SERVER['SCRIPT_NAME'] = 'index.php';

        parent::setUp();

        $this->helperModel = new DynamicModel([self::ATTRIBUTE_NAME]);
        ob_start();
        $this->helperForm = ActiveForm::begin(['action' => '/something', 'enableClientScript' => false]);
        ActiveForm::end();
        ob_end_clean();

        $this->activeField = new ActiveField(['form' => $this->helperForm]);
        $this->activeField->model = $this->helperModel;
        $this->activeField->attribute = self::ATTRIBUTE_NAME;
    }

    // Tests :

    public function testRadioList(): void
    {
        $html = $this->activeField->radioList([1 => 'name1', 2 => 'name2'])->render();

        $expectedHtml = <<<HTML
<div class="form-group field-dynamicmodel-attributename">
<label class="control-label">Attribute Name</label>
<input type="hidden" name="DynamicModel[attributeName]" value=""><div id="dynamicmodel-attributename" role="radiogroup"><div class="radio"><label><input type="radio" name="DynamicModel[attributeName]" value="1"> name1</label></div>
<div class="radio"><label><input type="radio" name="DynamicModel[attributeName]" value="2"> name2</label></div></div>

<p class="help-block help-block-error"></p>
</div>
HTML;
        self::assertStringEqualsStringIgnoringLineEndings($expectedHtml, $html);
    }

    public function testCheckboxList(): void
    {
        $html = $this->activeField->checkboxList([1 => 'name1', 2 => 'name2'])->render();

        $expectedHtml = <<<HTML
<div class="form-group field-dynamicmodel-attributename">
<label class="control-label">Attribute Name</label>
<input type="hidden" name="DynamicModel[attributeName]" value=""><div id="dynamicmodel-attributename"><div class="checkbox"><label><input type="checkbox" name="DynamicModel[attributeName][]" value="1"> name1</label></div>
<div class="checkbox"><label><input type="checkbox" name="DynamicModel[attributeName][]" value="2"> name2</label></div></div>

<p class="help-block help-block-error"></p>
</div>
HTML;
        self::assertStringEqualsStringIgnoringLineEndings($expectedHtml, $html);
    }

    /**
     * @see https://github.com/yiisoft/yii2-bootstrap/issues/81
     */
    #[Depends('testRadioList')]
    public function testRadioListItemOptions(): void
    {
        $content = $this->activeField->radioList([1 => 'name1', 2 => 'name2'], [
            'itemOptions' => [
                'data-attribute' => 'test'
            ]
        ])->render();

        $this->assertStringContainsString('data-attribute="test"', $content);
    }

    /**
     * @see https://github.com/yiisoft/yii2-bootstrap/issues/81
     */
    #[Depends('testCheckboxList')]
    public function testCheckboxListItemOptions(): void
    {
        $content = $this->activeField->checkboxList([1 => 'name1', 2 => 'name2'], [
            'itemOptions' => [
                'data-attribute' => 'test'
            ]
        ])->render();

        $this->assertStringContainsString('data-attribute="test"', $content);
    }

    public function testHorizontalCssClasses(): void
    {
        $this->helperForm->layout = 'horizontal';

        $activeField = new ActiveField(['form' => $this->helperForm]);
        $activeField->model = $this->helperModel;
        $activeField->attribute = self::ATTRIBUTE_NAME;

        $html = $activeField->render();
        $expectedHtml = <<<EXPECTED
<div class="form-group field-dynamicmodel-attributename">
<label class="control-label col-sm-3" for="dynamicmodel-attributename">Attribute Name</label>
<div class="col-sm-6">
<input type="text" id="dynamicmodel-attributename" class="form-control" name="DynamicModel[attributeName]">
<p class="help-block help-block-error "></p>
</div>

</div>
EXPECTED;
        self::assertStringEqualsStringIgnoringLineEndings($expectedHtml, $html);
    }

    #[Depends('testHorizontalCssClasses')]
    public function testHorizontalCssClassesOverride(): void
    {
        $this->helperForm->layout = 'horizontal';

        $activeField = new ExtendedActiveField(['form' => $this->helperForm]);
        $activeField->model = $this->helperModel;
        $activeField->attribute = self::ATTRIBUTE_NAME;

        $html = $activeField->render();
        $expectedHtml = <<<EXPECTED
<div class="form-group field-dynamicmodel-attributename">
<label class="control-label col-md-4" for="dynamicmodel-attributename">Attribute Name</label>
<div class="col-md-6">
<input type="text" id="dynamicmodel-attributename" class="form-control" name="DynamicModel[attributeName]">
<p class="help-block help-block-error col-md-3"></p>
</div>

</div>
EXPECTED;
        self::assertStringEqualsStringIgnoringLineEndings($expectedHtml, $html);
    }
}
