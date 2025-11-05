<?php
require_once __DIR__ . '/../config/db.php';

abstract class Base_Model {
    protected $conn;
    protected $table_name;
    protected $primary_key;

    public function __construct($table_name, $primary_key) {
        global $db_conn;
        if ($db_conn === null) {
            die("Fatal Error: Koneksi database tidak terinisialisasi. Cek config/db.php.");
        }
        $this->conn = $db_conn;
        $this->table_name = $table_name;
        $this->primary_key = $primary_key;
    }

    public function getAllSimple() {
        $query = "SELECT * FROM $this->table_name WHERE deleted_at IS NULL";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table_name WHERE $this->primary_key = ? AND deleted_at IS NULL");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function save($data) {
        $id = $data[$this->primary_key] ?? null;
        unset($data[$this->primary_key]);
        
        $fields = array_keys($data);
        $values = array_values($data);
        $types = '';
        
        foreach($values as $value) {
            if (is_int($value) || is_numeric($value)) {
                $types .= 'i';
            } else {
                $types .= 's';
            }
        }

        if ($id) {
            $set_clauses = implode(" = ?, ", $fields) . " = ?";
            $query = "UPDATE $this->table_name SET $set_clauses WHERE $this->primary_key = ?";
            $stmt = $this->conn->prepare($query);
            $values[] = $id;
            $types .= 'i';
            $bind_params = array_merge([$types], $values);
            call_user_func_array([$stmt, 'bind_param'], $this->refValues($bind_params));
        } else {
            $placeholders = str_repeat('?,', count($fields) - 1) . '?';
            $field_names = implode(", ", $fields);
            $query = "INSERT INTO $this->table_name ($field_names) VALUES ($placeholders)";
            $stmt = $this->conn->prepare($query);
            $bind_params = array_merge([$types], $values);
            call_user_func_array([$stmt, 'bind_param'], $this->refValues($bind_params));
        }

        return $stmt->execute();
    }

    private function refValues($arr){
        $refs = array();
        foreach($arr as $key => $value)
            $refs[$key] = &$arr[$key];
        return $refs;
    }

    public function softDelete($id) {
        $current_time = date('Y-m-d H:i:s');
        $stmt = $this->conn->prepare("UPDATE $this->table_name SET deleted_at = ? WHERE $this->primary_key = ?");
        $stmt->bind_param("si", $current_time, $id);
        return $stmt->execute();
    }

    public function getDeleted() {
        $query = "SELECT * FROM $this->table_name WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function restore($id) {
        $stmt = $this->conn->prepare("UPDATE $this->table_name SET deleted_at = NULL WHERE $this->primary_key = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ========== FITUR BARU: AUTO-DELETE ==========
    public function autoDeleteOld($days = 30) {
        $date_threshold = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        $stmt = $this->conn->prepare("DELETE FROM $this->table_name WHERE deleted_at IS NOT NULL AND deleted_at < ?");
        $stmt->bind_param("s", $date_threshold);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    // ========== FITUR BARU: BULK RESTORE ==========
    public function restoreBulk($ids) {
        if (empty($ids) || !is_array($ids)) return 0;
        
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $query = "UPDATE $this->table_name SET deleted_at = NULL WHERE $this->primary_key IN ($placeholders)";
        $stmt = $this->conn->prepare($query);
        
        $types = str_repeat('i', count($ids));
        $bind_params = array_merge([$types], $ids);
        call_user_func_array([$stmt, 'bind_param'], $this->refValues($bind_params));
        
        $stmt->execute();
        return $stmt->affected_rows;
    }

    // ========== FITUR BARU: BULK FORCE DELETE ==========
    public function forceDeleteBulk($ids) {
        if (empty($ids) || !is_array($ids)) return 0;
        
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $query = "DELETE FROM $this->table_name WHERE $this->primary_key IN ($placeholders)";
        $stmt = $this->conn->prepare($query);
        
        $types = str_repeat('i', count($ids));
        $bind_params = array_merge([$types], $ids);
        call_user_func_array([$stmt, 'bind_param'], $this->refValues($bind_params));
        
        $stmt->execute();
        return $stmt->affected_rows;
    }
}
?>