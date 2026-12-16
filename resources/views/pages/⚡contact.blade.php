<?php

use App\Support\CompanySettings;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        $siteName = CompanySettings::name();

        return $this->view()
            ->title('Contact Us')
            ->layoutData([
                'description' => "Contact {$siteName} for Umrah packages, flight bookings, and tailored travel enquiries. Reach our specialists by phone, email, or WhatsApp.",
                'keywords' => 'contact Safwa Travel, Umrah booking enquiry, flight quote, travel agency support',
                'canonical' => route('contact'),
            ]);
    }
};
?>

<div>
    <livewire:sections.contact.hero />
    <livewire:sections.contact.get_in_touch />
    <livewire:sections.contact.map-section />
</div>
