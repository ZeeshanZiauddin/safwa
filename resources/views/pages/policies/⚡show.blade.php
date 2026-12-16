<?php

use App\Enums\PolicyType;
use App\Support\CompanySettings;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public PolicyType $policy;

    public string $content = '';

    public function mount(?string $slug = null): void
    {
        $slug ??= request()->segment(2);

        $this->policy = is_string($slug)
            ? (PolicyType::fromSlug($slug) ?? abort(404))
            : abort(404);

        $rawContent = (string) (
            CompanySettings::get('general.'.$this->policy->configKey(), '') ?? ''
        );

        $this->content = trim(strip_tags($rawContent)) !== ''
            ? (string) str($rawContent)->sanitizeHtml()
            : '';
    }

    public function render(): View
    {
        return $this->view()
            ->title($this->policy->title())
            ->layoutData([
                'description' => $this->policy->description(),
                'ogType' => 'article',
                'canonical' => route('policies.show', ['slug' => $this->policy->slug()]),
            ]);
    }
};
?>
<div>
    <livewire:sections.policies.hero
        :title="$policy->title()"
        :description="$policy->description()"
        :breadcrumb-current="$policy->title()"
    />

    <section id="travel-policies" class="bg-[#f8f5ef] py-16 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">
                <aside class="lg:sticky lg:top-28 lg:col-span-4 xl:col-span-3">
                    <livewire:sections.policies.policy-sidebar :active-policy="$policy" />
                </aside>

                <div class="space-y-6 lg:col-span-8 xl:col-span-9">
                    <article class="rounded-[18px] border border-[#e9e3d8] bg-white p-6 shadow-[0_10px_35px_rgba(0,0,0,0.04)] sm:p-10">
                        <span class="text-[11px] font-semibold uppercase tracking-[3px] text-[#dda555]">
                            Policy Details
                        </span>

                        <h2 class="mt-3 font-serif text-3xl font-semibold text-[#111111] sm:text-4xl">
                            {{ $policy->title() }}
                        </h2>

                        <p class="mt-3 text-sm leading-7 text-[#777777]">
                            {{ $policy->description() }}
                        </p>

                        <div class="my-6 h-px bg-[#e9e3d8]"></div>

                        @if ($content !== '')
                            <div class="space-y-4 text-sm leading-8 text-[#555555] [&_a]:text-[#c49a45] [&_a]:underline [&_h2]:mt-6 [&_h2]:font-serif [&_h2]:text-2xl [&_h2]:font-semibold [&_h2]:text-[#111111] [&_h3]:mt-5 [&_h3]:font-serif [&_h3]:text-xl [&_h3]:font-semibold [&_h3]:text-[#111111] [&_li]:ml-5 [&_ol]:list-decimal [&_ol]:space-y-2 [&_strong]:font-semibold [&_strong]:text-[#111111] [&_ul]:list-disc [&_ul]:space-y-2">
                                {!! $content !!}
                            </div>
                        @else
                            <div class="rounded-xl bg-[#f8f5ef] p-6 text-sm leading-7 text-[#777777]">
                                This policy is currently being updated. Please
                                <a wire:navigate.hover href="{{ route('contact') }}" class="font-semibold text-[#111111] underline hover:text-[#dda555]">
                                    contact our team
                                </a>
                                if you need any assistance.
                            </div>
                        @endif
                    </article>
                </div>
            </div>
        </div>
    </section>
</div>
