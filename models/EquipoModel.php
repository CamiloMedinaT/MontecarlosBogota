<?php
require_once __DIR__ . "/../config/Database.php";
class EquipoModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todos los equipos del inventario
     */
    public function getAll() {
        $query = "SELECT * FROM inventario";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene un equipo por su ID
     */
    public function getById($id) {
        $query = "SELECT * FROM inventario WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crea un nuevo equipo en el inventario
     */
    public function create($data) {
        $query = "INSERT INTO inventario (
            numero_oi, numero_documento, nombre_apellidos, cargo, sede, 
            centro_costo, area_gestion, mouse, teclado, diadema, 
            pantalla, morral, licencia_office, tipo, antivirus, 
            serial, estado_serial_oi, sucursal_facturacion, ciudad_entrega, 
            cuenta, nit, descripcion_serial, fecha_instalacion, fecha_inicio_facturacion, 
            observaciones, serial_fabrica, descripcion_lineal, tarifa, proveedor, 
            estado, hoja_vida_pdf, acta_devolucion_pdf
        ) VALUES (
            :numero_oi, :numero_documento, :nombre_apellidos, :cargo, :sede, 
            :centro_costo, :area_gestion, :mouse, :teclado, :diadema, 
            :pantalla, :morral, :licencia_office, :tipo, :antivirus, 
            :serial, :estado_serial_oi, :sucursal_facturacion, :ciudad_entrega, 
            :cuenta, :nit, :descripcion_serial, :fecha_instalacion, :fecha_inicio_facturacion, 
            :observaciones, :serial_fabrica, :descripcion_lineal, :tarifa, :proveedor, 
            :estado, :hoja_vida_pdf, :acta_devolucion_pdf
        )";

        $stmt = $this->db->prepare($query);
        
        // Asignar valores por defecto si no están presentes
        $data['mouse'] = $data['mouse'] ?? false;
        $data['teclado'] = $data['teclado'] ?? false;
        $data['diadema'] = $data['diadema'] ?? false;
        $data['pantalla'] = $data['pantalla'] ?? false;
        $data['morral'] = $data['morral'] ?? false;
        $data['licencia_office'] = $data['licencia_office'] ?? false;
        $data['antivirus'] = $data['antivirus'] ?? false;
        $data['estado'] = $data['estado'] ?? 'DISPONIBLE';

        return $stmt->execute($data);
    }

    /**
     * Actualiza un equipo existente
     */
    public function update($id, $data) {
        $query = "UPDATE inventario SET 
            numero_oi = :numero_oi, 
            numero_documento = :numero_documento, 
            nombre_apellidos = :nombre_apellidos, 
            cargo = :cargo, 
            sede = :sede, 
            centro_costo = :centro_costo, 
            area_gestion = :area_gestion, 
            mouse = :mouse, 
            teclado = :teclado, 
            diadema = :diadema, 
            pantalla = :pantalla, 
            morral = :morral, 
            licencia_office = :licencia_office, 
            tipo = :tipo, 
            antivirus = :antivirus, 
            serial = :serial, 
            estado_serial_oi = :estado_serial_oi, 
            sucursal_facturacion = :sucursal_facturacion, 
            ciudad_entrega = :ciudad_entrega, 
            cuenta = :cuenta, 
            nit = :nit, 
            descripcion_serial = :descripcion_serial, 
            fecha_instalacion = :fecha_instalacion, 
            fecha_inicio_facturacion = :fecha_inicio_facturacion, 
            observaciones = :observaciones, 
            serial_fabrica = :serial_fabrica, 
            descripcion_lineal = :descripcion_lineal, 
            tarifa = :tarifa, 
            proveedor = :proveedor, 
            estado = :estado, 
            hoja_vida_pdf = :hoja_vida_pdf, 
            acta_devolucion_pdf = :acta_devolucion_pdf 
        WHERE id = :id";

        $data['id'] = $id;
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data);
    }

    /**
     * Elimina un equipo del inventario
     */
    public function delete($id) {
        $query = "DELETE FROM inventario WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Busca equipos por diferentes criterios
     */
    public function search($criteria) {
        $query = "SELECT * FROM inventario WHERE 
            numero_oi LIKE :search OR 
            nombre_apellidos LIKE :search OR 
            serial LIKE :search OR 
            estado LIKE :search";
        
        $stmt = $this->db->prepare($query);
        $searchTerm = '%' . $criteria . '%';
        $stmt->bindParam(':search', $searchTerm);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Actualiza el estado de un equipo
     */
    public function updateStatus($id, $status, $acta_pdf = null) {
        $query = "UPDATE inventario SET estado = :estado";
        
        if ($acta_pdf) {
            $query .= ", acta_devolucion_pdf = :acta_pdf";
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':estado', $status);
        $stmt->bindParam(':id', $id);
        
        if ($acta_pdf) {
            $stmt->bindParam(':acta_pdf', $acta_pdf);
        }
        
        return $stmt->execute();
    }

    /**
     * Actualiza la hoja de vida PDF de un equipo
     */
    public function updateHojaVidaPdf($id, $pdf_path) {
        $query = "UPDATE inventario SET hoja_vida_pdf = :pdf_path WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':pdf_path', $pdf_path);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>