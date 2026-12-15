<?php

use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view()->title('Contact Us');
    }
};
?>

<div>
    <livewire:sections.contact.hero />
    <livewire:sections.contact.get_in_touch />
    <livewire:sections.contact.map-section />
</div>
