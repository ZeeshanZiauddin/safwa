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
            $featuredPackages = UmrahPackage::query()
                ->active()
                ->with('category')
                ->orderByDesc('is_featured')
                ->ordered()
                ->limit(6)
                ->get();
        } catch (\Throwable) {
            $featuredPackages = new Collection;
        }

        return $this->view()
            ->title('Home')
            ->layoutData([
                'ogTitle' => "{$siteName} | Umrah Packages & Worldwide Flights",
                'description' => "Plan your sacred Umrah journey and book worldwide flights with {$siteName}. Trusted guidance, comfortable hotels, and dedicated travel support.",
                'keywords' => 'Safwa Travel, Umrah packages, cheap flights, Makkah Madinah hotels, Islamic travel agency, flight booking',
                'canonical' => route('home'),
                'schema' => UmrahSeo::homeGraph($featuredPackages),
            ]);
    }
};
?>

<div>

    <livewire:sections.home.hero />
    <livewire:sections.home.features />
    <livewire:sections.home.about />
    <livewire:sections.home.umrah_packages />
    <livewire:sections.home.destination />
    <livewire:sections.home.why_us />
    <livewire:sections.home.reviews />
    <livewire:sections.home.cta />
</div>
