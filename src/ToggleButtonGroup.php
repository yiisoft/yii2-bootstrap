<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yii\bootstrap;

use yii\base\InvalidConfigException;

/**
 * ToggleButtonGroup allows rendering form inputs Checkbox/Radio toggle button groups.
 *
 * You can use this widget in an [[yii\bootstrap\ActiveForm|ActiveForm]] using the [[yii\widgets\ActiveField::widget()|widget()]]
 * method, for example like this:
 *
 * ```php
 * <?= $form->field($model, 'item_id')->widget(\yii\bootstrap\ToggleButtonGroup::class, [
 *     // configure additional widget properties here
 * ]) ?>
 * ```
 *
 * @see https://getbootstrap.com/javascript/#buttons-checkbox-radio
 *
 * @author Paul Klimov <klimov.paul@gmail.com>
 * @since 2.0.6
 */
class ToggleButtonGroup extends InputWidget
{
    /**
     * @var string input type, can be:
     * - 'checkbox'
     * - 'radio'
     */
    public string $type = '';
    /**
     * @var array<array-key, string> the data item used to generate the checkboxes.
     * The array values are the labels, while the array keys are the corresponding checkbox or radio values.
     */
    public array $items = [];
    /**
     * @var array<string, mixed> the HTML attributes for the label (button) tag.
     * @see Html::checkbox()
     * @see Html::radio()
     */
    public array $labelOptions = [];
    /**
     * @var bool whether the items labels should be HTML-encoded.
     */
    public bool $encodeLabels = true;


    /**
     * {@inheritdoc}
     */
    #[\Override]
    public function init(): void
    {
        parent::init();
        $this->registerPlugin('button');
        Html::addCssClass($this->options, 'btn-group');
        $this->options['data-toggle'] = 'buttons';
    }

    /**
     * {@inheritdoc}
     */
    #[\Override]
    public function run(): string
    {
        $this->options['item'] ??= [$this, 'renderItem'];
        $hasModel = $this->hasModel();
        if ($hasModel) {
            assert($this->model !== null && $this->attribute !== null);
        } else {
            assert($this->name !== null);
        }

        return match ($this->type) {
            'checkbox' => $hasModel
                ? Html::activeCheckboxList($this->model, $this->attribute, $this->items, $this->options)
                : Html::checkboxList($this->name, $this->value, $this->items, $this->options),
            'radio' => $hasModel
                ? Html::activeRadioList($this->model, $this->attribute, $this->items, $this->options)
                : Html::radioList($this->name, $this->value, $this->items, $this->options),
            default => throw new InvalidConfigException("Unsupported type '{$this->type}'"),
        };
    }

    /**
     * Default callback for checkbox/radio list item rendering.
     * @param int $index item index.
     * @param string $label item label.
     * @param string $name input name.
     * @param bool $checked whether value is checked or not.
     * @param int|string $value input value.
     * @return string generated HTML.
     * @see Html::checkbox()
     * @see Html::radio()
     */
    public function renderItem(int $index, string $label, string $name, bool $checked, int|string $value): string
    {
        $labelOptions = $this->labelOptions;
        Html::addCssClass($labelOptions, 'btn');
        if ($checked) {
            Html::addCssClass($labelOptions, 'active');
        }
        $type = $this->type;
        if ($this->encodeLabels) {
            $label = Html::encode($label);
        }
        return Html::$type($name, $checked, ['label' => $label, 'labelOptions' => $labelOptions, 'value' => $value]);
    }
}
