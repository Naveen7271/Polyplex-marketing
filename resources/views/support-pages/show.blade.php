<x-layouts.app :title="$supportPage->title . ' | Polyplex DigiPrint - Synthetic Paper & Specialty Print Media'">
    {{-- First Section: Atmospheric Hero Header matching Terms & Conditions design --}}
    <x-privacy-transparency-hero-section
        :headline="$supportPage->title"
        :description="$supportPage->hero_description ?? ''"
    />

    {{-- Second Section: Structured Content Sections --}}
    <x-support-page-content-section :sections="$supportPage->sections ?? []" />

    {{-- Third Section: Call to Action --}}
    @if ($supportPage->show_cta)
        <x-cta-section button-url="{{ route('contact') }}" />
    @endif
</x-layouts.app>
