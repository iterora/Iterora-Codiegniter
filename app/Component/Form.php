<?php

namespace App\Component;


use App\Component\Widget\Widget;

class Form implements HtmlComponent
{
    private string $template;
    private array $formWidget;
    private string $action;

    /**
     * @param string $action
     */
    public function __construct(string $action)
    {
        $this->template = "dashboard/form";
        $this->action = $action;
    }

    public function horizontalContainer(Widget $widget1,Widget $widget2)
    {
        $div = "<div class='row'>
        <div class='col-12 col-md-6'>{$widget1->getWidget()}</div>
        <div class='col-12 col-md-6'>{$widget2->getWidget()}</div>
</div>";

        $this->formWidget[] = $div;
        return $this;
    }

    public function verticalContainer(Widget $widget)
    {
        $div = "<div class='my-12'>
        {$widget->getWidget()}
</div>";

        $this->formWidget[] = $div;

        return $this;
    }

    public function build()
    {
        return $this;
    }

    public function getFormWidget(): array
    {
        return $this->formWidget;
    }

    public function getAction(): string
    {
        return $this->action;
    }


    public function render(): string
    {
        return view($this->template,['form'=>$this]);
    }
}