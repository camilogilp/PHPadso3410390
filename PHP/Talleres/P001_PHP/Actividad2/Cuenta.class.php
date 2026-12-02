<?php

class Cuenta
{
    private $numeroCuenta;
    private $nombreTitular;
    private $saldo;
    private $tipoCuenta;

    public function __construct($numeroCuenta, $nombreTitular, $saldo, $tipoCuenta)
    {
        $this->numeroCuenta = trim((string) $numeroCuenta);
        $this->nombreTitular = trim((string) $nombreTitular);
        $this->saldo = (float) $saldo;
        $this->tipoCuenta = trim((string) $tipoCuenta);
    }

    public function getNumeroCuenta() { return $this->numeroCuenta; }
    public function getNombreTitular() { return $this->nombreTitular; }
    public function getSaldo() { return $this->saldo; }
    public function getTipoCuenta() { return $this->tipoCuenta; }

    public function ingresar($monto)
    {
        $monto = $this->validarMonto($monto);
        $this->saldo += $monto;
        return 'Se ingresaron $' . number_format($monto, 2, ',', '.') . ' correctamente.';
    }

    public function retirar($monto)
    {
        $monto = $this->validarMonto($monto);
        if ($monto > $this->saldo) { throw new DomainException('Saldo insuficiente para realizar el retiro.'); }
        $this->saldo -= $monto;
        return 'Retiro realizado por $' . number_format($monto, 2, ',', '.') . '.';
    }

    public function pagarFactura($monto, $concepto)
    {
        $concepto = trim((string) $concepto);
        if ($concepto === '') { throw new InvalidArgumentException('Indica el concepto de la factura.'); }
        $this->retirar($monto);
        return 'Factura de ' . $concepto . ' pagada por $' . number_format((float) $monto, 2, ',', '.') . '.';
    }

    public function transferir($monto, Cuenta $destino)
    {
        if ($destino === $this || $destino->getNumeroCuenta() === $this->numeroCuenta) {
            throw new DomainException('La cuenta destino debe ser diferente de la cuenta origen.');
        }
        $monto = $this->validarMonto($monto);
        if ($monto > $this->saldo) { throw new DomainException('Saldo insuficiente para realizar la transferencia.'); }
        $this->saldo -= $monto;
        $destino->saldo += $monto;
        return 'Transferencia de $' . number_format($monto, 2, ',', '.') . ' realizada a ' . $destino->getNombreTitular() . '.';
    }

    private function validarMonto($monto)
    {
        if (!is_numeric($monto) || (float) $monto <= 0) {
            throw new InvalidArgumentException('El monto debe ser un número mayor que cero.');
        }
        return (float) $monto;
    }
}
