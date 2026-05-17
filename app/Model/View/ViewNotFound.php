<?php

namespace PHPEX\Model\View;

class ViewNotFound extends View
{
    protected $missingTemplate;

    public function __construct($missingTemplate = null)
    {
        $this->missingTemplate = $missingTemplate;
        parent::__construct('404');
    }

    public function render($data = [])
    {
        $data['missingTemplate'] = $this->missingTemplate;
        parent::render($data);
    }
}
