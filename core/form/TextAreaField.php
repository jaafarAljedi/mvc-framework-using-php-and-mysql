<?php
namespace app\core\form;
class TextAreaField extends BaseField
{
    public function renderInput(): string
    {
        return sprintf("<textarea name='%s' class='form-controls%s' style='width:200px;border-radius:10px;max-width:200px;'></textarea>", $this->attribute, $this->model->{$this->attribute}, $this->model->hasError($this->attribute) ? 'is-invalid' : '');
    }
}