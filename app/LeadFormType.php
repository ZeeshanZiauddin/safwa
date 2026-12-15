<?php

namespace App;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum LeadFormType: string implements HasColor, HasLabel
{
    case Umrah = 'umrah';
    case Flights = 'flights';
    case ContactForm = 'contact_form';
    case Others = 'others';

    public function getLabel(): string
    {
        return match ($this) {
            self::Umrah => 'Umrah',
            self::Flights => 'Flights',
            self::ContactForm => 'Contact Form',
            self::Others => 'Others',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Umrah => 'warning',
            self::Flights => 'info',
            self::ContactForm => 'success',
            self::Others => 'gray',
        };
    }
}
