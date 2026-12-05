<?php
// Creamos la clase usuario, pero en este caso no es
// abstract ya que ninguna clase más heredará
class Usuario
{
    //  Los nombres deben coincidir con las columnas de la tabla (usuarios)
    protected $id;
    protected $nombre;
    protected $apellido1;
    protected $apellido2;
    protected $email;
    protected $password;
    protected $telefono;
    protected $direccion;
    protected $ciudad;
    protected $fecha_nacimiento;
    protected $rol = "Cliente";
    protected $fecha_registro;
    protected $puntos = 0;

    /*
    - fetch_object() rellena las propiedades ANTES de llamar al constructor.
    - Por eso no hay que pisarlas con valores vacíos cuando se instancia sin argumentos.
    */

    /* Constructor */
    public function __construct($id = null, $nombre = null, $apellido1 = null, $apellido2 = null, $email = null, $password = null, $telefono = null,
        $direccion = null, $ciudad = null, $fecha_nacimiento = null, $rol = null,$fecha_registro = null, $puntos = null) 
    {
        if ($id !== null) {
            $this->id = $id;
        }
        if ($nombre !== null) {
            $this->nombre = $nombre;
        }
        if ($apellido1 !== null) {
            $this->apellido1 = $apellido1;
        }
        if ($apellido2 !== null) {
            $this->apellido2 = $apellido2;
        }
        if ($email !== null) {
            $this->email = $email;
        }
        if ($password !== null) {
            $this->password = $password;
        }
        if ($telefono !== null) {
            $this->telefono = $telefono;
        }
        if ($direccion !== null) {
            $this->direccion = $direccion;
        }
        if ($ciudad !== null) {
            $this->ciudad = $ciudad;
        }
        if ($fecha_nacimiento !== null) {
            $this->fecha_nacimiento = $fecha_nacimiento;
        }
        if ($rol !== null) {
            $this->rol = $rol;
        }
        if ($fecha_registro !== null) {
            $this->fecha_registro = $fecha_registro;
        }
        if ($puntos !== null) {
            $this->puntos = $puntos;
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

    // Nombre
    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }

    // Apellido1
    public function getApellido1()
    {
        return $this->apellido1;
    }

    public function setApellido1($apellido1)
    {
        $this->apellido1 = $apellido1;
        return $this;
    }

    // Apellido2
    public function getApellido2()
    {
        return $this->apellido2;
    }

    public function setApellido2($apellido2)
    {
        $this->apellido2 = $apellido2;
        return $this;
    }
    
    // Email
    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
        return $this;
    }

    // Password
    public function getPassword()
    {
        return $this->password;
    }

    public function setPassword($password)
    {
        $this->password = $password;
        return $this;
    }

    // Teléfono
    public function getTelefono()
    {
        return $this->telefono;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
        return $this;
    }

    // Direccion
    public function getDireccion()
    {
        return $this->direccion;
    }

    public function setDireccion($direccion)
    {
        $this->direccion = $direccion;
        return $this;
    }

    // Ciudad
    public function getCiudad()
    {
        return $this->ciudad;
    }

    public function setCiudad($ciudad)
    {
        $this->ciudad = $ciudad;
        return $this;
    }

    // Fecha_nacimiento
    public function getFechaNacimiento()
    {
        return $this->fecha_nacimiento;
    }

    public function setFechaNacimiento($fecha_nacimiento)
    {
        $this->fecha_nacimiento = $fecha_nacimiento;
        return $this;
    }

    // Rol
    public function getRol()
    {
        return $this->rol;
    }

    public function setRol($rol)
    {
        $this->rol = $rol;
        return $this;
    }

    // Fecha_registro
    public function getFechaRegistro()
    {
        return $this->fecha_registro;
    }

    public function setFechaRegistro($fecha_registro)
    {
        $this->fecha_registro = $fecha_registro;
        return $this;
    }
    
    // Puntos
    public function getPuntos()
    {
        return $this->puntos;
    }

    public function setPuntos($puntos)
    {
        $this->puntos = $puntos;
        return $this;
    }

    // Calcula cuántos puntos gana el usuario por un importe
    public static function calcularPuntosObtenidos($importe)
    {
        return (int) floor($importe * 10);
    }
}