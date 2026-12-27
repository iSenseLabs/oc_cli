<?php

class ControllerOcCliNotFound extends Controller {
    public function index() {
        if (!defined('OPENCART_CLI_MODE')) {
            return new Action('error/not_found'); // command line only
        }

        $this->oc_cli->echo_not_found();
    }
}