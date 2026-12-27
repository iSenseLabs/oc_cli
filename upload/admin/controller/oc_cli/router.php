<?php

class ControllerOcCliRouter extends Controller {
    public function index() {
        if (!defined('OPENCART_CLI_MODE')) {
            return new Action('error/not_found'); // command line only
        }

        return $this->oc_cli->router($this->registry);
    }
}