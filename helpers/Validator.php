<?php
// helpers/Validator.php
class Validator {
    private $data = [];
    private $errors = [];
    private $rules = [];

    public function __construct($data) {
        $this->data = $data;
    }

    public function validate($field, $rules) {
        $this->rules[$field] = $rules;
        return $this;
    }

    public function fails() {
        foreach ($this->rules as $field => $rules) {
            $value = $this->data[$field] ?? null;
            
            foreach ($rules as $rule) {
                if (is_string($rule)) {
                    $this->applyRule($field, $value, $rule);
                } elseif (is_array($rule)) {
                    $ruleName = key($rule);
                    $params = $rule[$ruleName];
                    $this->applyRule($field, $value, $ruleName, $params);
                }
            }
        }
        return !empty($this->errors);
    }

    private function applyRule($field, $value, $rule, $params = []) {
        switch ($rule) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->errors[$field][] = ucfirst($field) . " wajib diisi.";
                }
                break;
            
            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = ucfirst($field) . " harus berupa email yang valid.";
                }
                break;
            
            case 'numeric':
                if (!empty($value) && !is_numeric($value)) {
                    $this->errors[$field][] = ucfirst($field) . " harus berupa angka.";
                }
                break;
            
            case 'between':
                if (!empty($value) && is_numeric($value)) {
                    $min = $params[0] ?? 0;
                    $max = $params[1] ?? PHP_INT_MAX;
                    if ($value < $min || $value > $max) {
                        $this->errors[$field][] = ucfirst($field) . " harus antara {$min} dan {$max}.";
                    }
                }
                break;
            
            case 'in':
                if (!empty($value) && !in_array($value, $params)) {
                    $allowed = implode(', ', $params);
                    $this->errors[$field][] = ucfirst($field) . " harus salah satu dari: {$allowed}.";
                }
                break;
            
            case 'unique':
                if (!empty($value)) {
                    global $db_conn;
                    $table = $params[0] ?? '';
                    $column = $params[1] ?? $field;
                    $exceptId = $params[2] ?? null;
                    
                    $query = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ? AND deleted_at IS NULL";
                    if ($exceptId) {
                        $idColumn = $params[3] ?? 'id';
                        $query .= " AND {$idColumn} != ?";
                    }
                    
                    $stmt = $db_conn->prepare($query);
                    if ($exceptId) {
                        $stmt->bind_param("si", $value, $exceptId);
                    } else {
                        $stmt->bind_param("s", $value);
                    }
                    $stmt->execute();
                    $result = $stmt->get_result()->fetch_assoc();
                    
                    if ($result['count'] > 0) {
                        $this->errors[$field][] = ucfirst($field) . " sudah digunakan.";
                    }
                }
                break;
            
            case 'confirmed':
                $confirmField = $params[0] ?? $field . '_confirmation';
                $confirmValue = $this->data[$confirmField] ?? null;
                if (!empty($value) && $value !== $confirmValue) {
                    $this->errors[$field][] = ucfirst($field) . " tidak cocok dengan konfirmasi.";
                }
                break;
            
            case 'dateFormat':
                if (!empty($value)) {
                    $format = $params[0] ?? 'Y-m-d';
                    $d = DateTime::createFromFormat($format, $value);
                    if (!$d || $d->format($format) !== $value) {
                        $this->errors[$field][] = ucfirst($field) . " harus berformat {$format}.";
                    }
                }
                break;
        }
    }

    public function errors() {
        return $this->errors;
    }

    public function getFirstError() {
        foreach ($this->errors as $fieldErrors) {
            return $fieldErrors[0];
        }
        return null;
    }
}
?>