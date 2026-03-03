<?php

use app\core\form\TextAreaField;
 /**@var $model \app\models\contactForm */ 
$this->pageTitle = 'Contact us';
?>
<h1>Contact us</h1>
<?php $form=\app\core\form\Form::begin(" ",'post') ?>
<?=$form->field($model,'subject')?>
<?=$form->field($model,'email')?>
<?=new TextAreaField($model,'body')?>
<input type="submit" value="submit" style="background-color:#0064ff6b;border-radius:5px;outilne:none;" >
<?php \app\core\form\Form::end();?>
