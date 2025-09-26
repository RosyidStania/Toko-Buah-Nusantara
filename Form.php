<?php

class Form
{
    private $action;
    private $method;
    private $fields = [];

    public function __construct($action, $method = 'POST')
    {
        $this->action = $action;
        $this->method = $method;
    }

    public function addTextField($name, $label, $required = false)
    {
        $this->fields[] = "
            <div class='form-group'>
                <label for='$name'>$label</label>
                <input type='text' name='$name' id='$name' " . ($required ? 'required' : '') . ">
            </div>
        ";
    }

    public function addPasswordField($name, $label, $required = false)
    {
        $this->fields[] = "
            <div class='form-group'>
                <label for='$name'>$label</label>
                <input type='password' name='$name' id='$name' " . ($required ? 'required' : '') . ">
            </div>
        ";
    }

    public function addTextarea($name, $label, $rows = 4, $required = false)
    {
        $this->fields[] = "
            <div class='form-group'>
                <label for='$name'>$label</label>
                <textarea name='$name' id='$name' rows='$rows' " . ($required ? 'required' : '') . "></textarea>
            </div>
        ";
    }

    public function addDropdown($name, $label, $options = [], $required = false)
    {
        $fieldHtml = "<div class='form-group'><label for='$name'>$label</label><select name='$name' id='$name' " . ($required ? 'required' : '') . ">";
        $fieldHtml .= "<option value='' disabled selected>-- Pilih salah satu --</option>";
        foreach ($options as $value => $text) {
            $fieldHtml .= "<option value='$value'>$text</option>";
        }
        $fieldHtml .= "</select></div>";
        $this->fields[] = $fieldHtml;
    }

    public function addRadioGroup($name, $label, $options = [], $required = false)
    {
        $fieldHtml = "<div class='form-group'><label>$label</label><div class='radio-group'>";
        foreach ($options as $value => $text) {
            $fieldHtml .= "
                <label class='radio-label'>
                    <input type='radio' name='$name' value='$value' " . ($required ? 'required' : '') . "> $text
                </label>
            ";
        }
        $fieldHtml .= "</div></div>";
        $this->fields[] = $fieldHtml;
    }

    public function addCheckbox($name, $label, $value = 'true', $required = false)
    {
        $this->fields[] = "
            <div class='form-group checkbox-group'>
                <input type='checkbox' name='$name' id='$name' value='$value' " . ($required ? 'required' : '') . ">
                <label for='$name'>$label</label>
            </div>
        ";
    }

    public function addSubmitButton($value)
    {
        $this->fields[] = "<button type='submit' class='btn-submit'>$value</button>";
    }

    public function render()
    {
        echo "<form action='{$this->action}' method='{$this->method}' class='order-form'>";
        foreach ($this->fields as $field) {
            echo $field;
        }
        echo "</form>";
    }
}
?>