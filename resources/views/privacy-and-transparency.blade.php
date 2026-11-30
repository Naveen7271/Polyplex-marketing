<x-layouts.app :title="'Privacy & Transparency | Polyplex DigiPrint - Synthetic Paper & Specialty Print Media'">
    {{-- First Section: Atmospheric Hero Header --}}
    <x-privacy-transparency-hero-section />

    {{-- Second Section: Privacy & Transparency Content (Sections 1 through 13) --}}
    <x-privacy-transparency-content-section />

    {{-- Third Section: Call to Action --}}
    <x-cta-section button-url="{{ route('contact') }}" />
</x-layouts.app>
