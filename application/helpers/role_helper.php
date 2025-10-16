<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function check_access()
{
    $CI =& get_instance();  // ambil instance CI

    $session = $CI->session->userdata('sess_userdata_pakopintar');
    
    // Jika belum login, redirect ke login
    if (!$session) {
        redirect('login');
    }

    $user_role = $session['role_id'];
    $current_module = $CI->uri->segment(1); // segment URL pertama (admin/app/trainer)

    // Mapping role -> akses controller
    $allowed_roles = [
        'admin'   => ['1'],     
        'trainer' => ['5'],     
        'app'     => ['0'],    
    ];

    if (array_key_exists($current_module, $allowed_roles)) {
        if (!in_array($user_role, $allowed_roles[$current_module])) {
            redirect('app');
        }
    }
}
