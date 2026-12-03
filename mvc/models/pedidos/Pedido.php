<?php
// Creamos la clase pedido, pero en este caso no es
// abstract ya que ninguna clase más heredará
class Pedido
{
    //  Los nombres deben coincidir con las columnas de la tabla (pedidos)
    protected $id;
    protected $usuario_id;
    protected $estado;
    protected $fecha_pedido;
    protected $subtotal;
    protected $descuento;
    protected $total;
    protected $metodo_pago;
    protected $estado_pago;

    /*
    - fetch_object() rellena las propiedades ANTES de llamar al constructor.
    - Por eso no hay que pisarlas con valores vacíos cuando se instancia sin argumentos.
    */

    /* Constructor */
    public function __construct($id = null, $usuario_id = null, $estado = null, $fecha_pedido = null, $subtotal = null,
        $descuento = null, $total = null, $metodo_pago = null, $estado_pago = null)
    {
        if ($id !== null) {
            $this->id = $id;
        }
        if ($usuario_id !== null) {
            $this->usuario_id = $usuario_id;
        }
        if ($estado !== null) {
            $this->estado = $estado;
        }
        if ($fecha_pedido !== null) {
            $this->fecha_pedido = $fecha_pedido;
        }
        if ($subtotal !== null) {
            $this->subtotal = $subtotal;
        }
        if ($descuento !== null) {
            $this->descuento = $descuento;
        }
        if ($total !== null) {
            $this->total = $total;
        }
        if ($metodo_pago !== null) {
            $this->metodo_pago = $metodo_pago;
        }
        if ($estado_pago !== null) {
            $this->estado_pago = $estado_pago;
        }
    }

    // GETTERS Y SETTERS

    // Id
    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    // Usuario_id
    public function getUsuarioId()
    {
        return $this->usuario_id;
    }

    public function setUsuarioId($usuario_id)
    {
        $this->usuario_id = $usuario_id;
        return $this;
    }

    // Estado
    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
        return $this;
    }

    // Fecha_pedido
    public function getFechaPedido()
    {
        return $this->fecha_pedido;
    }

    public function setFechaPedido($fecha_pedido)
    {
        $this->fecha_pedido = $fecha_pedido;
        return $this;
    }

    // Subtotal
    public function getSubtotal()
    {
        return $this->subtotal;
    }

    public function setSubtotal($subtotal)
    {
        $this->subtotal = $subtotal;
        return $this;
    }

    // Descuento
    public function getDescuento()
    {
        return $this->descuento;
    }

    public function setDescuento($descuento)
    {
        $this->descuento = $descuento;
        return $this;
    }

    // Total
    public function getTotal()
    {
        return $this->total;
    }

    public function setTotal($total)
    {
        $this->total = $total;
        return $this;
    }

    // Metodo_pago
    public function getMetodoPago()
    {
        return $this->metodo_pago;
    }

    public function setMetodoPago($metodo_pago)
    {
        $this->metodo_pago = $metodo_pago;
        return $this;
    }

    // Estado_pago
    public function getEstadoPago()
    {
        return $this->estado_pago;
    }

    public function setEstadoPago($estado_pago)
    {
        $this->estado_pago = $estado_pago;
        return $this;
    }
}