<?php
class Cotizacion {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function getAll() {
        $sql = "SELECT * FROM tblDocumentosMaestro ORDER BY IdDocumento DESC";
        $result = $this->db->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tblDocumentosMaestro WHERE IdDocumento = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function getDetalles($id) {
        $stmt = $this->db->prepare("SELECT * FROM tblServiciosDetalle WHERE IdDocumento = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    
    public function create($maestro, $detalles) {
        $this->db->begin_transaction();
        
        try {
            $stmt = $this->db->prepare("INSERT INTO tblDocumentosMaestro (TipoDocumento, IdVehiculo, Placa, FechaGeneracion, CostoTotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sisss", $maestro['TipoDocumento'], $maestro['IdVehiculo'], $maestro['Placa'], $maestro['FechaGeneracion'], $maestro['CostoTotal']);
            $stmt->execute();
            $idDoc = $this->db->insert_id;
            
            $stmtDet = $this->db->prepare("INSERT INTO tblServiciosDetalle (IdDocumento, Partida, TipoItem, Descripcion, Cantidad, CostoUnitario, CostoSubtotal) VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            foreach ($detalles as $det) {
                $stmtDet->bind_param("iisssdd", $idDoc, $det['Partida'], $det['TipoItem'], $det['Descripcion'], $det['Cantidad'], $det['CostoUnitario'], $det['CostoSubtotal']);
                $stmtDet->execute();
            }
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }
}
?>
