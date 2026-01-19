<?php

namespace App\Controllers;

use Smarty;

abstract class Controller
{
    protected Smarty $smarty;

    public function __construct()
    {
        $this->smarty = new Smarty();
        $this->smarty->setTemplateDir(__DIR__ . '/../../templates');
        $this->smarty->setCompileDir(__DIR__ . '/../../storage/smarty/compile');
        $this->smarty->setCacheDir(__DIR__ . '/../../storage/smarty/cache');
        $this->smarty->setConfigDir(__DIR__ . '/../../storage/smarty/config');
        
        $appConfig = require __DIR__ . '/../../config/app.php';
        $this->smarty->assign('app_name', $appConfig['name']);
        $this->smarty->assign('base_url', $appConfig['base_url']);
    }

    protected function render(string $template, array $data = []): void
    {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }
        $this->smarty->display($template);
    }
}

