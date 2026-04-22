<?php

namespace validators;

use core\Validator;

class LoginValidator extends Validator
{
    
    /**
     * @inheritDoc
     */
    protected function rules(): void
    {
        // TODO: Implement rules() method.
        // Email
        $this->required('email', 'Email');
        $this->email('email', 'Email');
        
        // Password
        $this->required('password', 'Password');
    }
}