<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MethodFilter {
    public function check_method() {
        $allowed_methods = ['GET', 'POST', 'HEAD'];
        if (!in_array($_SERVER['REQUEST_METHOD'], $allowed_methods)) {
            show_error('HTTP method not allowed', 405);
        }
    }
}
