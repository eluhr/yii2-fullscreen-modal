<?php

namespace yii2assets\fullscreenmodal;

use yii\bootstrap5\Modal;

/**
 * Fullscreen Modal
 * @author Sathti Seethaphon <dixonsatit@gmail.com>
 */
class FullscreenModal extends Modal
{
    public $modalBodyPadding= '20px;';

    /**
     * Initializes the widget.
     */
    public function init()
    {

       $this->options = array_merge([
           'class' => 'modal-fs fade',
       ], $this->options);

       $padding = $this->modalBodyPadding===false? '0' : $this->modalBodyPadding;
       $this->getView()->registerCss("
        .modal-fs .modal-body{
          padding:{$padding};
        }
       ");

        parent::init();

        FullscreenModalAsset::register($this->getView());
    }
}
