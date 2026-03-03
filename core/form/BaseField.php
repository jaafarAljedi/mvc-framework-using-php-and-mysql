<?php
namespace app\core\form;

use app\core\Model;
abstract class BaseField
{
    public Model $model;
    public string $attribute;
    public function __construct($model, $attribute)
    {
        $this->model = $model;
        $this->attribute = $attribute;
    }
    abstract public function renderInput(): string;
    public function __tostring()
    {
        return sprintf('
        <div class="form-group" style="width:fit-content;"> 
        <div>
        <label style="" >%s</label>
        </div>
        %s
        <div class="invalid-feedback" style="color:red;" >
        %s
        </div>
        </div>
        ',
            $this->model->getLabel($this->attribute),
            $this->renderInput(),
            $this->model->getFirstError($this->attribute)
        );
    }
    //specifieng the field type
    public function type($attribute)
    {
        if ($attribute == 'password' || $attribute == 'email') {
            return $attribute;
        } else if ($attribute == 'confirmPassword') {
            return 'password';
        } else  {
            return 'text';
        }
    }
}