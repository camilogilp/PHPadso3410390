<?php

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
        $this->nombre = trim((string) $nombre);
        $this->sueldo = (float) $sueldo;
        $this->email = trim((string) $email);
        $this->fechaNacimiento = (string) $fechaNacimiento;
        $this->peso = (float) $peso;
        $this->altura = (float) $altura;
    }

    private function debePagarImpuestos($sueldo)
    {
        return $sueldo > 2000000;
    }

    public function pagaImpuestos()
    {
        return $this->debePagarImpuestos($this->sueldo);
    }

    public function calcularEdad()
    {
        $fecha = DateTime::createFromFormat('!Y-m-d', $this->fechaNacimiento);
        $errores = DateTime::getLastErrors();
        if (!$fecha || ($errores !== false && ($errores['warning_count'] > 0 || $errores['error_count'] > 0)) || $fecha > new DateTime('today')) {
            return null;
        }
        return $fecha->diff(new DateTime('today'))->y;
    }

    // Resume nombre e información tributaria, como solicita la guía.
    public function imprimir()
    {
        return $this->nombre . ($this->pagaImpuestos()
            ? ' debe pagar impuestos porque su sueldo supera los $2.000.000.'
            : ' no debe pagar impuestos porque su sueldo no supera los $2.000.000.');
    }

    public function getNombre() { return $this->nombre; }
    public function getSueldo() { return $this->sueldo; }
    public function getEmail() { return $this->email; }
    public function getFechaNacimiento() { return $this->fechaNacimiento; }
    public function getPeso() { return $this->peso; }
    public function getAltura() { return $this->altura; }
}
