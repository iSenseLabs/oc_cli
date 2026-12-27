<?php

class ControllerOcCliStartup extends Controller {
    public function index() {
        if (!defined('OPENCART_CLI_MODE')) {
            return new Action('error/not_found'); // command line only
        }

        $this->attach_libraries();
    }

    private function attach_libraries() {
        $this->registry->set('user', new Cart\User($this->registry));
        $this->registry->set('oc_cli', new OC_CLI($this->registry));
    }
}