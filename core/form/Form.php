<?php
namespace app\core\form;

use app\core\Model;
use app\core\form\InputField;
class Form
{
    public static function begin($action, $method)
    {
        echo "<div style='border:1px solid #bcb8ff; padding:10px;width:fit-content;border-radius:10px;background-color:#bcb8ff;'>
        <form action=' ' method='post'>";
        return new Form();
    }
    public static function end()
    {
        echo "</form>
        </div>";
    }
    public function field(Model $model, $attribute)
    {
        return new InputField($model, $attribute);
    }
}