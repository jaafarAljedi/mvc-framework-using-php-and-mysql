<?php
$this->pageTitle = 'Register';
?>
<h1>create an account</h1>
<?php $form = app\core\form\Form::begin(" ", "post") ?>
<?php echo $form->field($model, 'firstname') ?>
<?php echo $form->field($model, 'lastname') ?>
<?php echo $form->field($model, 'email') ?>
<?php echo $form->field($model, 'password') ?>
<?php echo $form->field($model, 'confirmPassword') ?>
<input type="submit" value="submit" style="background-color:#0064ff6b">
<?php app\core\form\Form::end() ?>