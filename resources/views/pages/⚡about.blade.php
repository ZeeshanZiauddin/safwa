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
            ->title('About Us')
            ->layoutData([
                'description' => "Learn about {$siteName}, our mission, values, and dedicated travel services for Umrah pilgrims and international travelers.",
                'keywords' => 'about Safwa Travel, Umrah travel agency, trusted travel specialists, Islamic travel services',
                'canonical' => route('about'),
            ]);
    }
};
?>

<div class="about-page">
    <livewire:sections.about.hero />
    <livewire:sections.about.welcom-safwa />
    <livewire:sections.about.story />
    <livewire:sections.about.mission_vission />
    <livewire:sections.about.services />
    <livewire:sections.about.why_choose />
    <livewire:sections.about.journey_process />
    <livewire:sections.about.cta />
</div>
