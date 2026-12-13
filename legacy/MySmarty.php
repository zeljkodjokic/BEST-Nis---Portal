<?php
require('smarty/libs/Smarty.class.php');

class MySmarty extends Smarty
{
    public function __construct()
    {
        parent::__construct();

        $this->setTemplateDir('tpl/');
        $this->setCompileDir('smarty/templates_c');
        $this->setConfigDir('smarty/conf');
        $this->setCacheDir('smarty/cache');
    }
}