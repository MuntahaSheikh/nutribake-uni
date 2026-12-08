<!-- Methodology / Workflow -->
<div class="border-t border-[#E8DDCF] pt-16 space-y-12">
    <div class="max-w-2xl space-y-2">
        <span class="text-[11px] uppercase font-bold text-[#5E7252] bg-[#EEF3EB] px-3 py-1 rounded-full border border-[#D4E0CD] inline-block tracking-wider">Methodology &amp; Workflow</span>
        <h2 class="font-serif text-3xl sm:text-4xl font-normal text-[#3D261E] tracking-tight">Our Approach</h2>
        <p class="text-xs uppercase font-bold text-[#C97D36] tracking-wide">Research → Formulate → Bake → Evaluate → Improve → Serve</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
        $stages = [
        ['num' => '01', 'stage' => 'Stage 1', 'title' => 'Research', 'desc' => 'Investigating clinical nutrition literature, functional flours (banana flour), and glycemic kinetics.'],
        ['num' => '02', 'stage' => 'Stage 2', 'title' => 'Formulate', 'desc' => 'Recipe engineering combining food science precision with optimal macronutrient and fiber balance.'],
        ['num' => '03', 'stage' => 'Stage 3', 'title' => 'Bake', 'desc' => 'Controlled temperature baking trials maintaining integrity of fiber and natural lipids.'],
        ['num' => '04', 'stage' => 'Stage 4', 'title' => 'Evaluate', 'desc' => 'Rigorous sensory panel testing comparing taste, texture, aroma, and appearance.'],
        ['num' => '05', 'stage' => 'Stage 5', 'title' => 'Improve', 'desc' => 'Data-driven formulation refinement to guarantee high consumer acceptability.'],
        ['num' => '06', 'stage' => 'Stage 6', 'title' => 'Serve', 'desc' => 'Digital catalog, portion guidelines, and personalized automated recommendations.']
        ];
        @endphp

        @foreach($stages as $stage)
        <div class="p-6 rounded-3xl bg-white/90 border border-[#E8DDCF] shadow-sm space-y-3 flex flex-col justify-between hover:shadow-md hover:-translate-y-1 transition-all duration-300">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-serif text-2xl font-normal text-[#C97D36]">{{ $stage['num'] }}</span>
                    <span class="text-[10px] uppercase font-bold px-2.5 py-0.5 rounded-full bg-[#FAF0E4] border border-[#EAD2B9] text-[#C97D36]">{{ $stage['stage'] }}</span>
                </div>
                <h3 class="font-serif text-xl text-[#3D261E] font-medium">{{ $stage['title'] }}</h3>
                <p class="text-xs sm:text-[13px] text-[#2A1F1B]/75 leading-relaxed">{{ $stage['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>