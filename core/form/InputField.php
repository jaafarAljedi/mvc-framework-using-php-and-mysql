<?php
namespace app\core\form;
use app\core\Model;
class InputField extends BaseField
{

    public function __construct($model, $attribute)
    {
        parent::__construct($model, $attribute);
    }
    
    public function renderInput(): string{
       return sprintf("<input type='%s' name='%s' value='%s' class='form-controls%s' style='margin-top:4px;margin-bottom:4px; width:200px;border-radius:10px; outline:none;'>",
         $this->type($this->attribute),
            $this->attribute,
            $this->model->{$this->attribute},
            $this->model->hasError($this->attribute) ? 'is-invalid' : ''
    );
    }
}