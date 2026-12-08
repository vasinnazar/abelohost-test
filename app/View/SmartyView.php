<?php

declare(strict_types=1);

namespace App\View;

use Smarty\Smarty;

final class SmartyView
{
    private readonly Smarty $smarty;

    public function __construct(string $templateDirectory, string $compileDirectory)
    {
        $this->smarty = new Smarty();
        $this->smarty->setTemplateDir($templateDirectory);
        $this->smarty->setCompileDir($compileDirectory);
        $this->smarty->setEscapeHtml(true);
    }

    public function render(string $template, array $data = []): string
    {
        $view = $this->smarty->createTemplate($template);
        $view->assign($data);
        return $view->fetch();
    }
}
