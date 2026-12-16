<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap\data;

use yii\base\Model;
use yii\captcha\CaptchaValidator;

/**
 * Class Singer
 *
 * @author Daniel Gomez Pan <pana_1990@hotmail.com>
 */
class Singer extends Model
{
    public ?string $firstName = null;
    public ?string $lastName = null;
    public ?string $test = null;

    public function rules(): array
    {
        return [
            [['lastName'], 'default', 'value' => 'Lennon'],
            [['lastName'], 'required'],
            [['underscore_style'], CaptchaValidator::class],
            [['test'], 'required', 'when' => function ($model) {
                return $model->firstName === 'cebe';
            }],
        ];
    }
}
