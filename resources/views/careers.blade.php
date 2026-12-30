@php
    $careerJobs = [];
    $hrEmail = 'careers@polyplex.com';
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('career_jobs')) {
            $careerJobs = \App\Models\CareerJob::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->get()
                ->map(static fn (\App\Models\CareerJob $job): array => $job->toViewArray())
                ->all();
        }
        $hrEmail = \App\Models\SiteSetting::careersHrEmail();
    } catch (\Throwable) {
        $careerJobs = [];
    }
@endphp

<x-layouts.app :title="'Careers | Polyplex DigiPrint - Synthetic Paper & Specialty Print Media'">
    {{-- First Section of Careers Page: Hero Section ("Make your mark.") --}}
    <x-careers-hero-section />

    {{-- Second Section of Careers Page: Footprint Stats & Current Opportunities Notice --}}
    <x-careers-culture-section :show-empty-notice="empty($careerJobs)" />

    {{-- Third Section of Careers Page: Open Positions Dropdowns --}}
    @if (!empty($careerJobs))
        <x-careers-positions-section :jobs="$careerJobs" :hr-email="$hrEmail" />
    @endif

    {{-- Call to Action: Have an Application in Mind? --}}
    <x-cta-section />
</x-layouts.app>
