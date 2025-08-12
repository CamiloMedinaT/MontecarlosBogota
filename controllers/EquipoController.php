<?php
require_once "./models/EquipoModel.php";
class EquipoController {
    private $model;

    public function __construct() {
        $this->model = new EquipoModel();
    }

    /**
     * Muestra la lista completa de equipos
     */
    public function index() {
        $equipos = $this->model->getAll();
        require_once 'views/layouts/header.php';
        require_once 'views/equipos/index.php';
        require_once 'views/layouts/footer.php';
    }

    /**
     * Muestra el formulario para agregar un nuevo equipo
     * y procesa el formulario cuando se envía
     */
    public function agregar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':numero_oi' => $_POST['numero_oi'] ?? null,
                ':numero_documento' => $_POST['numero_documento'] ?? null,
                ':nombre_apellidos' => $_POST['nombre_apellidos'] ?? null,
                ':cargo' => $_POST['cargo'] ?? null,
                ':sede' => $_POST['sede'] ?? null,
                ':centro_costo' => $_POST['centro_costo'] ?? null,
                ':area_gestion' => $_POST['area_gestion'] ?? null,
                ':mouse' => isset($_POST['mouse']) ? 1 : 0,
                ':teclado' => isset($_POST['teclado']) ? 1 : 0,
                ':diadema' => isset($_POST['diadema']) ? 1 : 0,
                ':pantalla' => isset($_POST['pantalla']) ? 1 : 0,
                ':morral' => isset($_POST['morral']) ? 1 : 0,
                ':licencia_office' => isset($_POST['licencia_office']) ? 1 : 0,
                ':tipo' => $_POST['tipo'] ?? null,
                ':antivirus' => isset($_POST['antivirus']) ? 1 : 0,
                ':serial' => $_POST['serial'] ?? null,
                ':estado_serial_oi' => $_POST['estado_serial_oi'] ?? null,
                ':sucursal_facturacion' => $_POST['sucursal_facturacion'] ?? null,
                ':ciudad_entrega' => $_POST['ciudad_entrega'] ?? null,
                ':cuenta' => $_POST['cuenta'] ?? null,
                ':nit' => $_POST['nit'] ?? null,
                ':descripcion_serial' => $_POST['descripcion_serial'] ?? null,
                ':fecha_instalacion' => $_POST['fecha_instalacion'] ?? null,
                ':fecha_inicio_facturacion' => $_POST['fecha_inicio_facturacion'] ?? null,
                ':observaciones' => $_POST['observaciones'] ?? null,
                ':serial_fabrica' => $_POST['serial_fabrica'] ?? null,
                ':descripcion_lineal' => $_POST['descripcion_lineal'] ?? null,
                ':tarifa' => $_POST['tarifa'] ?? null,
                ':proveedor' => $_POST['proveedor'] ?? null,
                ':estado' => $_POST['estado'] ?? 'DISPONIBLE',
                ':hoja_vida_pdf' => null,
                ':acta_devolucion_pdf' => null
            ];

            if ($this->model->create($data)) {
                $_SESSION['success'] = 'Equipo agregado correctamente';
            } else {
                $_SESSION['error'] = 'Error al agregar el equipo';
            }
            header("Location: /equipos/index");
            exit();
        }

        require_once 'views/layouts/header.php';
        require_once 'views/equipos/agregar.php';
        require_once 'views/layouts/footer.php';
    }

    /**
     * Muestra el formulario para editar un equipo
     * y procesa el formulario cuando se envía
     */
    public function editar($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':numero_oi' => $_POST['numero_oi'] ?? null,
                ':numero_documento' => $_POST['numero_documento'] ?? null,
                ':nombre_apellidos' => $_POST['nombre_apellidos'] ?? null,
                ':cargo' => $_POST['cargo'] ?? null,
                ':sede' => $_POST['sede'] ?? null,
                ':centro_costo' => $_POST['centro_costo'] ?? null,
                ':area_gestion' => $_POST['area_gestion'] ?? null,
                ':mouse' => isset($_POST['mouse']) ? 1 : 0,
                ':teclado' => isset($_POST['teclado']) ? 1 : 0,
                ':diadema' => isset($_POST['diadema']) ? 1 : 0,
                ':pantalla' => isset($_POST['pantalla']) ? 1 : 0,
                ':morral' => isset($_POST['morral']) ? 1 : 0,
                ':licencia_office' => isset($_POST['licencia_office']) ? 1 : 0,
                ':tipo' => $_POST['tipo'] ?? null,
                ':antivirus' => isset($_POST['antivirus']) ? 1 : 0,
                ':serial' => $_POST['serial'] ?? null,
                ':estado_serial_oi' => $_POST['estado_serial_oi'] ?? null,
                ':sucursal_facturacion' => $_POST['sucursal_facturacion'] ?? null,
                ':ciudad_entrega' => $_POST['ciudad_entrega'] ?? null,
                ':cuenta' => $_POST['cuenta'] ?? null,
                ':nit' => $_POST['nit'] ?? null,
                ':descripcion_serial' => $_POST['descripcion_serial'] ?? null,
                ':fecha_instalacion' => $_POST['fecha_instalacion'] ?? null,
                ':fecha_inicio_facturacion' => $_POST['fecha_inicio_facturacion'] ?? null,
                ':observaciones' => $_POST['observaciones'] ?? null,
                ':serial_fabrica' => $_POST['serial_fabrica'] ?? null,
                ':descripcion_lineal' => $_POST['descripcion_lineal'] ?? null,
                ':tarifa' => $_POST['tarifa'] ?? null,
                ':proveedor' => $_POST['proveedor'] ?? null,
                ':estado' => $_POST['estado'] ?? 'DISPONIBLE',
                ':hoja_vida_pdf' => $_POST['hoja_vida_pdf_existente'] ?? null,
                ':acta_devolucion_pdf' => $_POST['acta_devolucion_pdf_existente'] ?? null
            ];

            if ($this->model->update($id, $data)) {
                $_SESSION['success'] = 'Equipo actualizado correctamente';
            } else {
                $_SESSION['error'] = 'Error al actualizar el equipo';
            }
            header("Location: /equipos/index");
            exit();
        }

        $equipo = $this->model->getById($id);
        if (!$equipo) {
            header("Location: /equipos/index");
            exit();
        }

        require_once 'views/layouts/header.php';
        require_once 'views/equipos/editar.php';
        require_once 'views/layouts/footer.php';
    }

    /**
     * Elimina un equipo
     */
    public function eliminar($id) {
        if ($this->model->delete($id)) {
            $_SESSION['success'] = 'Equipo eliminado correctamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar el equipo';
        }
        header("Location: /equipos/index");
        exit();
    }

    /**
     * Cambia el estado de un equipo
     */
    public function cambiarEstado($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $estado = $_POST['estado'];
            $acta_pdf = null;

            // Manejar la subida del acta de devolución si el estado es DEVUELTO
            if ($estado === 'DEVUELTO' && isset($_FILES['acta_devolucion']) && $_FILES['acta_devolucion']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'assets/pdfs/';
                $fileName = 'acta_devolucion_' . $id . '_' . time() . '.pdf';
                $uploadFile = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['acta_devolucion']['tmp_name'], $uploadFile)) {
                    $acta_pdf = $uploadFile;
                }
            }

            if ($this->model->updateStatus($id, $estado, $acta_pdf)) {
                $_SESSION['success'] = 'Estado actualizado correctamente';
            } else {
                $_SESSION['error'] = 'Error al actualizar el estado';
            }
        }
        header("Location: /equipos/index");
        exit();
    }

    /**
     * Genera y actualiza la hoja de vida en PDF
     */
    public function generarHojaVida($id) {
        // Aquí iría la lógica para generar el PDF
        // Por ejemplo, usando FPDF o TCPDF
        
        $pdfPath = 'assets/pdfs/hoja_vida_' . $id . '_' . time() . '.pdf';
        
        // Simulación de generación de PDF
        // En un caso real, aquí generarías el PDF con los datos del equipo
        file_put_contents($pdfPath, "Contenido del PDF generado para el equipo ID: $id");

        if ($this->model->updateHojaVidaPdf($id, $pdfPath)) {
            $_SESSION['success'] = 'Hoja de vida generada correctamente';
        } else {
            $_SESSION['error'] = 'Error al generar la hoja de vida';
        }
        header("Location: /equipos/editar/$id");
        exit();
    }

    /**
     * Busca equipos según criterios
     */
    public function buscar() {
        $criterio = $_GET['q'] ?? '';
        $equipos = $this->model->search($criterio);
        
        require_once 'views/layouts/header.php';
        require_once 'views/equipos/index.php';
        require_once 'views/layouts/footer.php';
    }
}
?>