<?php

namespace App\Component\Widget;

class TextInput implements Widget
{
    private string $name;
    private string $placeholder;
    private bool $required;
    private string $widget;

    /**
     * @param string $name
     * @param bool $required
     */
    public function __construct(string $name,
                                ?string $placeholder="",
                                bool $required=true)
    {
        $this->name = $name;
        $this->placeholder = $placeholder;
        $this->required = $required;
    }



    public function getWidget()
    {
        // mengubah huruf awal menjadi kapital
        $label       = ucfirst($this->name);
        $required    = "";
        // harapannya apabila redirect back maka bisa diambil value lama
        // agar user tidak perlu isi dari awal
        $value       = set_value($this->name, old($this->name)) ?? "";

        // error message untuk field ini
        $error = validation_show_error($this->name);
        $errorMessage = $error ? "<div class=\"validation\">{$error}</div>" : "";


        if ($this->required == true){
            $required = "required";
        }

        $this->widget =
            <<<HTML
    <label class="form-label {$required}" for="input-{$this->name}">{$label}</label>
    <input
        class=""
        value="{$value}"
        type="text"
        name="{$this->name}"
        id="input-{$this->name}"
        placeholder="{$this->placeholder}"
        {$required}>
        
        {$errorMessage}
HTML;

        return $this->widget;
    }
}