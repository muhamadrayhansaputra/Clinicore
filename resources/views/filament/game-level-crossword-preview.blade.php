<div class="space-y-5">
    @if ($preview['issues'] !== [])
        <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
            <p class="font-semibold">Papan tetap ditampilkan. Ditemukan masalah pada pola jawaban:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($preview['issues'] as $issue)
                    <li>{{ $issue }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
            Pola jawaban TTS valid dan papan siap digunakan.
        </div>
    @endif

    @if ($preview['cells'] === [])
        <div class="rounded-xl border border-gray-200 bg-gray-50 p-8 text-center text-sm text-gray-600">
            Papan belum dapat dibuat karena soal atau koordinat belum lengkap.
        </div>
    @else
        <div class="overflow-auto rounded-2xl border border-gray-200 bg-white p-5">
            <div
                class="mx-auto grid w-max"
                style="grid-template-columns: repeat({{ $preview['columns'] }}, 2.35rem); grid-template-rows: repeat({{ $preview['rows'] }}, 2.35rem);"
                aria-label="Pratinjau papan teka-teki silang level {{ $level->level_number }}"
            >
                @foreach ($preview['cells'] as $cell)
                    <div
                        class="relative flex h-[2.35rem] w-[2.35rem] items-center justify-center border border-gray-500 text-sm font-bold text-gray-900 {{ $cell['has_conflict'] ? '!border-red-700 !bg-red-100 text-red-800' : 'bg-white' }}"
                        style="grid-column: {{ $cell['column'] + 1 }}; grid-row: {{ $cell['row'] + 1 }};"
                        title="{{ $cell['has_conflict'] ? 'Konflik jawaban pada kotak ini' : 'Kotak papan TTS' }}"
                    >
                        @if ($cell['numbers'] !== [])
                            <span class="absolute left-0.5 top-0.5 text-[9px] leading-none text-gray-500">
                                {{ implode('/', $cell['numbers']) }}
                            </span>
                        @endif
                        <span class="{{ count($cell['preview_letters']) > 1 ? 'text-[10px]' : '' }}">
                            {{ implode('/', $cell['preview_letters']) }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($preview['entries'] !== [])
        <div class="grid gap-4 md:grid-cols-2">
            @foreach (['across' => 'Mendatar', 'down' => 'Menurun'] as $direction => $label)
                <section class="rounded-xl border border-gray-200 p-4">
                    <h3 class="mb-2 text-xs font-bold uppercase tracking-wider text-gray-600">{{ $label }}</h3>
                    <div class="space-y-2">
                        @foreach (collect($preview['entries'])->where('direction', $direction) as $entry)
                            <div class="flex gap-2 text-sm text-gray-800">
                                <span class="font-bold">{{ $entry['number'] }}.</span>
                                <span>{{ $entry['prompt'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</div>
