<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\extensions\bootstrap;

use PHPUnit\Framework\Attributes\Group;
use yii\bootstrap\Modal;
use yii\web\View;

#[Group('bootstrap')]
final class ModalTest extends TestCase
{
    public function testBodyOptions(): void
    {
        $out = Modal::widget([
            'id' => 'dialog',
            'bodyOptions' => ['class' => 'modal-body test', 'style' => 'text-align:center;']
        ]);


        $expected = <<<EXPECTED

<div id="dialog" class="fade modal" role="dialog" tabindex="-1">
<div class="modal-dialog ">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

</div>
<div class="modal-body test" style="text-align:center;">

</div>

</div>
</div>
</div>
EXPECTED;

        self::assertStringEqualsStringIgnoringLineEndings($expected, $out);
    }

    public function testToggleAndFooterWithoutHeader(): void
    {
        $html = Modal::widget([
            'id' => 'details',
            'toggleButton' => ['label' => 'Open'],
            'closeButton' => false,
            'footer' => 'Actions',
        ]);
        $this->assertStringContainsString('data-toggle="modal" data-target="#details">Open</button>', $html);
        $this->assertStringNotContainsString('modal-header', $html);
        $this->assertStringContainsString("<div class=\"modal-footer\">\nActions\n</div>", $html);
    }

    public function testClientOptions(): void
    {
        $view = new View();
        Modal::widget(['id' => 'default-modal', 'view' => $view]);
        Modal::widget(['id' => 'disabled-modal', 'view' => $view, 'clientOptions' => false]);

        self::assertSame(['jQuery(\'#default-modal\').modal({"show":false});'], array_values($view->js[View::POS_READY]));
    }
}
