<?php

namespace validators;

use core\Validator;

class RegisterValidator extends Validator
{
    
    /**
     * @inheritDoc
     */
    protected function rules(): void
    {
        // TODO: Implement rules() method.
        
        // Username
        $this->required('username', 'Username');
        $this->minLength('username', 'Username', 3);
        $this->maxLength('username', 'Username', 50);
        $this->regex(
            'username',
            'Username',
            '/^[a-zA-Z0-9_]+$/',
            'Username hanya boleh huruf, angka, dan underscore.'
        );
        
        // Email
        $this->required('email', 'Email');
        $this->email('email', 'Email');
        $this->maxLength('email', 'Email', 150);
        
        // Telepon
        $this->required('phone', 'Nomor telepon');
        $this->regex(
            'phone',
            'Nomor telepon',
            '/^(\+62|62|0)[0-9]{8,13}$/',
            'Format nomor telepon tidak valid. Contoh: 081234567890'
        );
        
        // Password
        $this->required('password', 'Password');
        $this->minLength('password', 'Password', 8);
        $this->regex(
            'password',
            'Password',
            '/[A-Z]/',
            'Password harus mengandung minimal 1 huruf kapital.'
        );
        $this->regex(
            'password',
            'Password',
            '/[0-9]/',
            'Password harus mengandung minimal 1 angka.'
        );
        
        // Konfirmasi password
        $this->match('confirm', 'Konfirmasi password', 'password', 'password');
    }
}