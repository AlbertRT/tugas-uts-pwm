<?php

namespace validators;

use core\Validator;

class ReportValidator extends Validator
{
    protected function rules(): void
    {
        $this->required('type', 'Tipe laporan');
        $this->regex('type', 'Tipe laporan', '/^(lost|claims)$/', 'Tipe laporan tidak valid.');
        
        $this->required('title', 'Judul');
        $this->minLength('title', 'Judul', 5);
        $this->maxLength('title', 'Judul', 200);
        
        $this->required('description', 'Deskripsi');
        $this->minLength('description', 'Deskripsi', 10);
        
        $this->required('category_id', 'Kategori');
        $this->required('incident_date', 'Tanggal kejadian');
        $this->required('location_id', 'Stasiun lokasi');
    }
}