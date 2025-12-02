<?php
class Usuario {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function login($nombre, $password) {
        $stmt = $this->db->prepare("SELECT * FROM tblUsuarios WHERE Nombre = ? AND Estatus = 'Activo'");
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['Contrasena'])) {
                return $row;
            }
        }
        return false;
    }
    
    public function getAll() {
        $sql = "SELECT * FROM tblUsuarios";
        $result = $this->db->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tblUsuarios WHERE IdUsuario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function create($data) {
        $hash = password_hash($data['Contrasena'], PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO tblUsuarios (Nombre, Contrasena, Rol, Estatus) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $data['Nombre'], $hash, $data['Rol'], $data['Estatus']);
        return $stmt->execute();
    }
    
    public function update($id, $data) {
        if (!empty($data['Contrasena'])) {
            $hash = password_hash($data['Contrasena'], PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE tblUsuarios SET Nombre = ?, Contrasena = ?, Rol = ?, Estatus = ? WHERE IdUsuario = ?");
            $stmt->bind_param("ssssi", $data['Nombre'], $hash, $data['Rol'], $data['Estatus'], $id);
        } else {
            $stmt = $this->db->prepare("UPDATE tblUsuarios SET Nombre = ?, Rol = ?, Estatus = ? WHERE IdUsuario = ?");
            $stmt->bind_param("sssi", $data['Nombre'], $data['Rol'], $data['Estatus'], $id);
        }
        return $stmt->execute();
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tblUsuarios WHERE IdUsuario = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
