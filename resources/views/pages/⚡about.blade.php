<?php

use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component {
    public function render(): View
    {
        return $this->view()->title('About Us');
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
