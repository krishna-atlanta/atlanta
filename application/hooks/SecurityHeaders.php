<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SecurityHeaders {
    public function set_security_headers() {
        // X-Frame-Options
        header("X-Frame-Options: DENY");
        
        // Strict-Transport-Security
        header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
        
        // Content-Security-Policy
        //header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self';");
        
        // X-Content-Type-Options
        //header("X-Content-Type-Options: nosniff");
        
        // Referrer-Policy
        //header("Referrer-Policy: no-referrer");
        
        // Permissions-Policy
        //header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
    }
}
