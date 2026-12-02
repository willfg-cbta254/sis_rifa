<?php

namespace App;

enum CustomerState: string
{
    case Aguascalientes = 'Aguascalientes';
    case BajaCalifornia = 'Baja California';
    case BajaCaliforniaSur = 'Baja California Sur';
    case Campeche = 'Campeche';
    case Chiapas = 'Chiapas';
    case Chihuahua = 'Chihuahua';
    case MexicoCity = 'Ciudad de México';
    case Coahuila = 'Coahuila';
    case Colima = 'Colima';
    case Durango = 'Durango';
    case Guanajuato = 'Guanajuato';
    case Guerrero = 'Guerrero';
    case Hidalgo = 'Hidalgo';
    case Jalisco = 'Jalisco';
    case MexicoState = 'Estado de México';
    case Michoacan = 'Michoacán';
    case Morelos = 'Morelos';
    case Nayarit = 'Nayarit';
    case NuevoLeon = 'Nuevo León';
    case Oaxaca = 'Oaxaca';
    case Puebla = 'Puebla';
    case Queretaro = 'Querétaro';
    case QuintanaRoo = 'Quintana Roo';
    case SanLuisPotosi = 'San Luis Potosí';
    case Sinaloa = 'Sinaloa';
    case Sonora = 'Sonora';
    case Tabasco = 'Tabasco';
    case Tamaulipas = 'Tamaulipas';
    case Tlaxcala = 'Tlaxcala';
    case Veracruz = 'Veracruz';
    case Yucatan = 'Yucatán';
    case Zacatecas = 'Zacatecas';

    /**
     * @return array<int, string>
     */
    public static function options(): array
    {
        return array_map(static fn (self $state): string => $state->value, self::cases());
    }
}
