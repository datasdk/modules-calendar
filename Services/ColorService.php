<?php

namespace Modules\Calendar\Services;


class ColorService
{
    protected array $blueColors = [
        '#0A3D91', // Mørk kongeblå
        '#0762E9', // Klar blå
        '#1B55AC', // Dybere mellemblå
        '#4E6ADF', // Lidt lysere blå
        '#1959B1', // Kraftig blå
        '#006BB1', // Standard blå
        '#0092D0', // Lysere blå med lidt tyrkis
        '#00A6E0', // Blå-tyrkis
        '#00BFD8', // Stærk tyrkis
        '#00D8C0'  // Lys tyrkis
    ];

    protected array $greenColors = [
        '#28A745', // Standard grøn (Bootstrap grøn)
        '#32B768', // Frisk grøn
        '#3FCF80', // Lidt lysere grøn
        '#5BE38F', // Lyst græsgrøn
        '#7EF0A5', // Mintgrøn
        '#A4F7C0', // Lys pastelgrøn
        '#C1FFD7', // Meget lys limegrøn
        '#A2F5A2', // Frisk æblegrøn
        '#8DF18D', // Mellem lysgrøn
        '#73E673'  // Klar limegrøn
    ];

    protected array $redColors = [
        '#D0021B', // Klar rød
        '#E53935', // Kraftig rød
        '#F44336', // Standard rød
        '#EF5350', // Lidt lysere rød
        '#FF6B6B', // Pastel rød
        '#FF8A80', // Lys rød
        '#FF5252', // Neon rød
        '#FF1744', // Intens rød
        '#FF3D00', // Rød-orange
        '#E57373'  // Støvet rød
    ];

    protected array $yellowColors = [
        '#F8E71C', // Klar gul
        '#FFEB3B', // Standard gul
        '#FFF176', // Lys gul
        '#FFEE58', // Mild gul
        '#FFF59D', // Blød gul
        '#FFFF00', // Primær gul
        '#FFD600', // Intens gul
        '#FFC107', // Gylden gul
        '#FFE082', // Lys pastel gul
        '#FFF9C4'  // Lys citron gul
    ];

    protected array $purpleColors = [
        '#9C27B0', // Klar lilla
        '#AB47BC', // Lys lilla
        '#BA68C8', // Pastel lilla
        '#CE93D8', // Blød lilla
        '#D1C4E9', // Lys lavendel
        '#7B1FA2', // Mørk lilla
        '#8E24AA', // Varm lilla
        '#B39DDB', // Lys violet
        '#C6A3FF', // Lilla blå nuance
        '#E1BEE7'  // Meget lys lilla
    ];

    public function randomBlue(): string
    {
        return $this->blueColors[array_rand($this->blueColors)];
    }

    public function randomGreen(): string
    {
        return $this->greenColors[array_rand($this->greenColors)];
    }

    public function randomRed(): string
    {
        return $this->redColors[array_rand($this->redColors)];
    }

    public function randomYellow(): string
    {
        return $this->yellowColors[array_rand($this->yellowColors)];
    }

    
    public function randomPurple(): string
    {
        return $this->purpleColors[array_rand($this->purpleColors)];
    }

}
