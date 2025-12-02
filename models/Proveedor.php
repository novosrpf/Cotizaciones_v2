<?php
class Proveedor {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function getAll() {
        $sql = "SELECT * FROM tblProveedores";
        $result = $this->db->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tblProveedores WHERE IdProveedor = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO tblProveedores (Nombre, Correo, Telefono, TipoProveedor, Estatus) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $data['Nombre'], $data['Correo'], $data['Telefono'], $data['TipoProveedor'], $data['Estatus']);
        return $stmt->execute();
    }
    
    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE tblProveedores SET Nombre = ?, Correo = ?, Telefono = ?, TipoProveedor = ?, Estatus = ? WHERE IdProveedor = ?");
        $stmt->bind_param("sssssi", $data['Nombre'], $data['Correo'], $data['Telefono'], $data['TipoProveedor'], $data['Estatus'], $id);
        return $stmt->execute();
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tblProveedores WHERE IdProveedor = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
