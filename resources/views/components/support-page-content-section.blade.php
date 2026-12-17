{{--
Dynamic Business Support Page Content Section
Matches the Terms & Conditions / Privacy & Transparency content design.
--}}
@props([
    'sections' => [],
])

<section id="support-page-content" class="w-full bg-white py-14 sm:py-20 lg:py-24 selection:bg-blue-100">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-12 sm:space-y-14 text-slate-800 font-sans">
            @foreach ($sections as $section)
                @php
                    $heading = trim((string) ($section['heading'] ?? ''));
                    $body = trim((string) ($section['body'] ?? ''));
                    $subHeading = trim((string) ($section['sub_heading'] ?? ''));
                    $items = is_array($section['items'] ?? null) ? $section['items'] : [];
                    $note = trim((string) ($section['note'] ?? ''));

                    $bodyParagraphs = $body !== ''
                        ? array_values(array_filter(array_map('trim', preg_split('/\r?\n\s*\r?\n/', $body) ?: [])))
                        : [];

                    $noteParagraphs = $note !== ''
                        ? array_values(array_filter(array_map('trim', preg_split('/\r?\n\s*\r?\n/', $note) ?: [])))
                        : [];
                @endphp

                <article class="space-y-4">
                    @if ($heading !== '')
                        <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                            {{ $heading }}
                        </h2>
                    @endif

                    @foreach ($bodyParagraphs as $paragraph)
                        <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                            {!! nl2br(e($paragraph)) !!}
                        </p>
                    @endforeach

                    @if ($subHeading !== '')
                        <h3 class="font-heading font-semibold text-base sm:text-[17px] text-[#0E4174] pt-1">
                            {{ $subHeading }}
                        </h3>
                    @endif

                    @if (! empty($items))
                        <ul class="space-y-2 pl-1">
                            @foreach ($items as $item)
                                @php
                                    $term = trim((string) ($item['term'] ?? ''));
                                    $description = trim((string) ($item['description'] ?? ''));
                                @endphp
                                @if ($term !== '' && $description !== '')
                                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                                        <span><strong class="font-semibold text-[#0E4174]">{{ $term }}:</strong> {{ $description }}</span>
                                    </li>
                                @elseif ($description !== '')
                                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed text-[#0E4174]">
                                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                                        <span>{{ $description }}</span>
                                    </li>
                                @elseif ($term !== '')
                                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed text-[#0E4174]">
                                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                                        <span><strong class="font-semibold text-[#0E4174]">{{ $term }}</strong></span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @endif

                    @foreach ($noteParagraphs as $noteParagraph)
                        <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed pt-1">
                            {!! nl2br(e($noteParagraph)) !!}
                        </p>
                    @endforeach
                </article>
            @endforeach
        </div>
    </div>
</section>
