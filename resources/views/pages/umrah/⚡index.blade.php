<?php

use App\Models\UmrahPackage;
use App\Support\CompanySettings;
use App\Support\UmrahSeo;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        $siteName = CompanySettings::name();

        try {
            $packages = UmrahPackage::query()
                ->active()
                ->with('category')
                ->ordered()
                ->get();
        } catch (\Throwable) {
            $packages = new Collection;
        }

        return $this->view()
            ->title('Umrah Packages')
            ->layoutData([
                'description' => "Explore economy, family, and luxury Umrah packages with {$siteName}. Includes flights, Makkah and Madinah hotels, visa processing, and guided transfers.",
                'keywords' => 'Umrah packages, 5 star Umrah, family Umrah packages, Makkah hotels, Madinah hotels, Umrah visa',
                'canonical' => route('umrah.list'),
                'schema' => UmrahSeo::listGraph($packages),
            ]);
    }
};
?>

<div>
    <livewire:sections.umrah.hero />
    <livewire:sections.umrah.packages />
    <livewire:sections.umrah.destination />
    <livewire:sections.umrah.booking_cards />
    <livewire:sections.umrah.faqs />
    <livewire:sections.umrah.cta />
</div>