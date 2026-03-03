<?php
/**@var $model \app\models\User */
$this->pageTitle = 'Login';
?>
<h1>login</h1>
<?php $form = app\core\form\Form::begin(" ", "post") ?>
<?php echo $form->field($model, 'email') ?>
<?php echo $form->field($model, 'password') ?>
<input type="submit" value="submit" style="background-color:#0064ff6b">
<?php app\core\form\Form::end() ?>