<?php

namespace validators;

use core\Validator;

class ReporterContactValidator extends Validator
{
    protected function rules(): void
    {
        // Nama wajib
        $this->required('contact_name', 'Nama');
        $this->maxLength('contact_name', 'Nama', 100);
        
        // Email & phone — minimal salah satu harus diisi
        $email = trim($this->data['contact_email'] ?? '');
        $phone = trim($this->data['contact_phone'] ?? '');
        
        if (empty($email) && empty($phone)) {
            $this->errors[] = 'Isi minimal email atau nomor telepon agar bisa dihubungi.';
        }
        
        // Validasi format kalau diisi
        if (!empty($email)) {
            $this->email('contact_email', 'Email');
        }
        if (!empty($phone)) {
            $this->regex(
                'contact_phone',
                'Nomor telepon',
                '/^(\+62|62|0)[0-9]{8,13}$/',
                'Format nomor telepon tidak valid. Contoh: 081234567890'
            );
        }
    }
}