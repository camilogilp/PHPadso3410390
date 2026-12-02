<?php

/** Persona: propiedades, constructor, saludo y destructor. */
class Persona
{
    public $nombre;
    public $apellido;
    public $edad;

    public function __construct($nombre, $apellido, $edad)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->edad = $edad;
    }

    public function saludar()
    {
        return 'Hola, soy ' . $this->nombre . ' ' . $this->apellido
            . ' y tengo ' . $this->edad . ' años.';
    }

    public function __destruct()
    {
        echo '<p>Objeto Persona destruido.</p>';
    }
}

/** Producto: propiedades privadas, getters y setters. */
class Producto
{
    private $id;
    private $nombre;
    private $descripcion;
    private $precio;

    public function __construct($id, $nombre, $descripcion, $precio)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
    }

    public function get_id() { return $this->id; }
    public function get_nombre() { return $this->nombre; }
    public function get_descripcion() { return $this->descripcion; }
    public function get_precio() { return $this->precio; }
    public function set_nombre($nombre) { $this->nombre = $nombre; }
    public function set_descripcion($descripcion) { $this->descripcion = $descripcion; }
    public function set_precio($precio) { $this->precio = $precio; }
}

/** Clase base y herencia de Auto y Moto (páginas 7 a 11). */
abstract class Vehiculo
{
    protected $motor_encendido = false;
    protected $cantidad_de_puertas;
    protected $cantidad_de_ruedas;
    protected $marca;

    protected function __construct($cantidad_de_puertas, $cantidad_de_ruedas, $marca)
    {
        $this->cantidad_de_puertas = $cantidad_de_puertas;
        $this->cantidad_de_ruedas = $cantidad_de_ruedas;
        $this->marca = $marca;
    }

    public function encenderMotor() { $this->motor_encendido = true; }
    public function apagarMotor() { $this->motor_encendido = false; }
    public function arrancar() { return $this->motor_encendido; }
}

class Auto extends Vehiculo
{
    public function __construct($cantidad_de_puertas, $cantidad_de_ruedas, $marca)
    {
        parent::__construct($cantidad_de_puertas, $cantidad_de_ruedas, $marca);
    }
}

class Moto extends Vehiculo
{
    public function __construct($cantidad_de_ruedas, $marca)
    {
        parent::__construct(0, $cantidad_de_ruedas, $marca);
    }
}

/** Ejercicio previo a Actividad 01: clase Empleado (página 14). */
class Empleado
{
    private $nombre;
    private $sueldo;
    private $email;
    private $fechaNacimiento;
    private $peso;
    private $altura;

    public function inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura)
    {
        $this->nombre = $nombre;
        $this->sueldo = (float) $sueldo;
        $this->email = $email;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->peso = (float) $peso;
        $this->altura = (float) $altura;
    }

    private function debePagarImpuestos($sueldo)
    {
        return $sueldo > 2000000;
    }

    public function calcularEdad()
    {
        $fecha = DateTime::createFromFormat('!Y-m-d', $this->fechaNacimiento);
        $errores = DateTime::getLastErrors();
        if (!$fecha || ($errores !== false && ($errores['warning_count'] || $errores['error_count']))) {
            return null;
        }
        return $fecha->diff(new DateTime('today'))->y;
    }

    public function imprimir()
    {
        $esc = static function ($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); };
        $edad = $this->calcularEdad();
        echo '<h3>Resultado del empleado</h3><ul>';
        echo '<li>Nombre: ' . $esc($this->nombre) . '</li>';
        echo '<li>Sueldo: $' . number_format($this->sueldo, 0, ',', '.') . '</li>';
        echo '<li>Email: ' . $esc($this->email) . '</li>';
        echo '<li>Fecha de nacimiento: ' . $esc($this->fechaNacimiento) . '</li>';
        echo '<li>Peso: ' . $esc($this->peso) . ' kg</li>';
        echo '<li>Altura: ' . $esc($this->altura) . ' m</li>';
        echo '<li>' . ($this->debePagarImpuestos($this->sueldo)
            ? 'Debe pagar impuestos (sueldo superior a $2.000.000).'
            : 'No debe pagar impuestos (sueldo de $2.000.000 o menos).') . '</li>';
        if ($edad === null) {
            echo '<li>No se pudo calcular la edad: fecha de nacimiento inválida.</li>';
        } else {
            echo '<li>Edad: ' . $edad . ' años. ' . ($edad >= 18 ? 'Puede votar.' : 'No puede votar.') . '</li>';
        }
        echo '</ul>';
    }
}
