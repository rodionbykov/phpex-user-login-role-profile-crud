<?php

namespace PHPEX\Model\View;

class View
{
    protected $template;
    protected $templatePath;

    public function __construct($template)
    {
        $this->template = $template;
        $this->templatePath = __DIR__ . '/../../../templates/' . $template . '.php';
    }

    public function render($data = [])
    {
        if (file_exists($this->templatePath)) {
            extract($data);

            $pageTitle = $data['pageTitle'] ?? $this->buildPageTitle();

            ob_start();
            include $this->templatePath;
            $content = ob_get_clean();

            $layoutPath = __DIR__ . '/../../../templates/layout.php';

            if (file_exists($layoutPath)) {
                include $layoutPath;
                return;
            }

            echo $content;
        } else {
            $viewNotFound = new ViewNotFound($this->template);
            $viewNotFound->render($data);
        }
    }

    protected function buildPageTitle(): string
    {
        $segments = explode('/', $this->template);
        $label = end($segments) ?: 'Home';

        return 'PHPEX | ' . ucwords(str_replace(['-', '_'], ' ', $label));
    }
}
