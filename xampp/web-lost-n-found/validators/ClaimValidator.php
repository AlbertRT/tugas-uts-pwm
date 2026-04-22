<?php

namespace validators;

use core\Validator;

class ClaimValidator extends Validator
{
    protected function rules(): void
    {
        // Deskripsi bukti wajib
        $this->required('proof_description', 'Deskripsi bukti');
        $this->minLength('proof_description', 'Deskripsi bukti', 20);
        
        // Kontak — hanya wajib kalau guest (tidak login)
        if (empty($this->data['_is_logged_in'])) {
            $this->required('claimer_name', 'Nama');
            
            $email = trim($this->data['claimer_email'] ?? '');
            $phone = trim($this->data['claimer_phone'] ?? '');
            
            if (empty($email) && empty($phone)) {
                $this->errors[] = 'Isi minimal email atau nomor telepon agar bisa dihubungi.';
            }
            if (!empty($email)) {
                $this->email('claimer_email', 'Email');
            }
            if (!empty($phone)) {
                $this->regex(
                    'claimer_phone', 'Nomor telepon',
                    '/^(\+62|62|0)[0-9]{8,13}$/',
                    'Format nomor telepon tidak valid. Contoh: 081234567890'
                );
            }
        }
    }
}