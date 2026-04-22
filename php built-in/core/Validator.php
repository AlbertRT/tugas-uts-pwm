<?php

namespace core;

abstract class Validator
{
    protected array $errors = [];
    protected array $data   = [];
    
    /**
     * Definisikan rules validasi di child class
     */
    abstract protected function rules(): void;
    
    /**
     * Jalankan validasi
     * @param array $data — biasanya $_POST
     */
    public function validate(array $data): bool
    {
        $this->data   = $data;
        $this->errors = [];
        
        $this->rules();
        
        return empty($this->errors);
    }
    
    /**
     * Ambil semua error
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    // ----------------------------------------------------------------
    // HELPER RULES — pakai di dalam rules() child class
    // ----------------------------------------------------------------
    
    protected function required(string $field, string $label): void
    {
        if (empty($this->data[$field])) {
            $this->errors[] = "{$label} wajib diisi.";
        }
    }
    
    protected function minLength(string $field, string $label, int $min): void
    {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) < $min) {
            $this->errors[] = "{$label} minimal {$min} karakter.";
        }
    }
    
    protected function maxLength(string $field, string $label, int $max): void
    {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) > $max) {
            $this->errors[] = "{$label} maksimal {$max} karakter.";
        }
    }
    
    protected function email(string $field, string $label): void
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "Format {$label} tidak valid.";
        }
    }
    
    protected function regex(string $field, string $label, string $pattern, string $message): void
    {
        if (!empty($this->data[$field]) && !preg_match($pattern, $this->data[$field])) {
            $this->errors[] = $message;
        }
    }
    
    protected function match(string $field, string $label, string $matchField, string $matchLabel): void
    {
        $a = $this->data[$field]      ?? '';
        $b = $this->data[$matchField] ?? '';
        if ($a !== $b) {
            $this->errors[] = "{$label} tidak cocok dengan {$matchLabel}.";
        }
    }
}