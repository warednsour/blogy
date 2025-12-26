<?php

namespace App\Controllers;

use Smarty;

abstract class BaseController
{
    protected Smarty $smarty;

    public function __construct()
    {
        $this->smarty = new Smarty();
        $this->smarty->setTemplateDir(TEMPLATES_PATH);
        $this->smarty->setCompileDir(SMARTY_COMPILE_DIR);
        $this->smarty->setCacheDir(SMARTY_CACHE_DIR);
        $this->smarty->setConfigDir(BASE_PATH . '/config/smarty');
        
        // Create directories if they don't exist
        if (!is_dir(SMARTY_COMPILE_DIR)) {
            mkdir(SMARTY_COMPILE_DIR, 0755, true);
        }
        if (!is_dir(SMARTY_CACHE_DIR)) {
            mkdir(SMARTY_CACHE_DIR, 0755, true);
        }
        
        $this->smarty->assign('baseUrl', '/');
    }

    protected function render(string $template, array $data = []): void
    {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }
        $this->smarty->display($template);
    }
}

