<?php

namespace App;


class BolsaVolumenConstante
{
    private $alto;
    private $ancho;

    private $volumen; // Volumen total de la bolsa
    public $volumenOcupado = 0.0; // Volumen ocupado por los objetos
    public $volumenDisponible; // Volumen disponible para agregar nuevos objetos

    public $objetos = [];

    public function __construct($alto, $ancho) {
        $this->alto = $alto;
        $this->ancho = $ancho;
        $this->volumen = $alto * $ancho * $ancho * 0.65; // 65% del volumen total
        $this->volumenOcupado = 0.0;
        $this->volumenDisponible = $this->volumen; // Inicialmente todo el volumen está disponible
    }

    public function agregarObjeto(float $largo, float $ancho, float $alto): array {

        if ($largo > $this->ancho || $ancho > $this->ancho || $alto > $this->alto) {
            return [
                'success' => false,
                'mensaje' => 'El objeto no entra: excede las dimensiones de la bolsa.',
                'volumenDisponible' => $this->getVolumenDisponible()
            ];
        }

        $volumenObjeto = $largo * $ancho * $alto;

        if ($volumenObjeto > ($this->volumen - $this->volumenOcupado)) {
            return [
                'success' => false,
                'mensaje' => 'El objeto no cabe: excede el volumen disponible.',
                'volumenDisponible' => $this->getVolumenDisponible(),
                'volumenOcupado' => $this->getVolumenOcupado(),
            ];
        }

        $this->volumenOcupado += $volumenObjeto;
        $this->volumenDisponible -= $volumenObjeto;

        // Agregar objeto
        $this->objetos[] = [
            'largo' => $largo,
            'ancho' => $ancho,
            'alto'  => $alto
        ];

        return [
            'success' => true,
            'mensaje' => 'Objeto agregado correctamente.',
            'volumenDisponible' => $this->getVolumenDisponible(),
            'volumenOcupado' => $this->getVolumenOcupado()
        ];
    }

    public function getAltoBolsa(): float {
        return $this->alto;
    }

    public function getAnchoBolsa(): float {
        return $this->ancho;
    }

    public function getVolumenTotal(): float {
        return $this->volumen;
    }

    public function getVolumenOcupado(): float {
        return $this->volumenOcupado;
    }

    public function getVolumenDisponible(): float {
        return $this->volumenDisponible;
    }

    public function getObjetos(): array {
        return $this->objetos;
    }

    public function vaciarBolsa(): void {
        $this->objetos = [];
        $this->volumen = $this->alto * $this->ancho; // Resetear volumen
        $this->volumenOcupado = 0.0;
        $this->volumenDisponible = $this->volumen;
    }
}

