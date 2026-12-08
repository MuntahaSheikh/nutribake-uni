<!-- Digital Architecture / Tech Stack -->
<div class="border-t border-[#E8DDCF] pt-16 space-y-8">
    <div class="max-w-2xl space-y-2">
        <span class="text-[11px] uppercase font-bold text-[#5E7252] bg-[#EEF3EB] px-3 py-1 rounded-full border border-[#D4E0CD] inline-block tracking-wider">Digital Architecture</span>
        <h2 class="font-serif text-2xl sm:text-3xl font-normal text-[#3D261E] tracking-tight">Technology Stack</h2>
        <p class="text-xs sm:text-[14px] text-[#2A1F1B]/75 leading-relaxed">Built using modern, scalable, and validated software frameworks supporting digital recommendations and product formulation analytics.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $techs = [
        'Frontend' => ['HTML5', 'CSS3 (Tailwind CSS)', 'JavaScript (ES6+)', 'React 18', 'Vite'],
        'Backend & APIs' => ['PHP (Laravel Framework)', 'Node.js Express', 'RESTful APIs', 'SMTP Mailer'],
        'Databases' => ['MySQL (Relational DBMS)', 'MongoDB'],
        'Version Control & Hosting' => ['Git', 'GitHub', 'Hostinger / Cloud Run']
        ];
        @endphp

        @foreach($techs as $title => $items)
        <div class="p-5 rounded-3xl bg-white/90 border border-[#E8DDCF] shadow-sm space-y-3">
            <span class="text-xs uppercase font-bold text-[#C97D36] block tracking-wide">{{ $title }}</span>
            <ul class="space-y-2">
                @foreach($items as $item)
                <li class="text-xs sm:text-[13px] text-[#3D261E] font-medium flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#5E7252]"></span>{{ $item }}
                </li>
                @endforeach
            </ul>
        </div>
        @endforeach
    </div>
</div>