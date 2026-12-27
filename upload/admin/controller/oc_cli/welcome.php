<?php

class ControllerOcCliWelcome extends Controller {
    public function index() {
        if (!defined('OPENCART_CLI_MODE')) {
            return new Action('error/not_found'); // command line only
        }

        $this->oc_cli->echo_welcome_message();
    }
}