@php
    $softwareMembers = \App\Models\TeamMember::where('group_type', 'software')
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    $nutritionMembers = \App\Models\TeamMember::where('group_type', 'nutrition')
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'asc')
        ->get();
@endphp

<!-- Meet Project Teams -->
<div id="software-eng-team-section" class="border-t border-[#E8DDCF] pt-16 space-y-12">
    <div class="max-w-2xl space-y-2">
        <span class="text-[11px] uppercase font-bold text-[#C97D36] bg-[#FAF0E4] px-3 py-1 rounded-full border border-[#EAD2B9] inline-block tracking-wider">Supervised Student Authorship · Group # 45</span>
        <h2 class="font-serif text-3xl sm:text-4xl font-normal text-[#3D261E] tracking-tight">Meet the Project Teams</h2>
        <p class="text-sm text-[#2A1F1B]/75 leading-relaxed">Supervised by Prof. Dr. Arifa Bhutto, NutriBake unites passionate final-year students from Software Engineering and Nutrition &amp; Food Science to build health-conscious bakery products.</p>
    </div>

    <!-- 1. Software Engineering Group (Dynamic Database Loop Sorted by sort_order) -->
    <div class="space-y-6">
        <div class="flex items-center gap-2.5">
            <div class="p-2 bg-[#FAF0E4] rounded-xl border border-[#EAD2B9] text-[#C97D36]">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m18 16 4-4-4-4"></path>
                    <path d="m6 8-4 4 4 4"></path>
                    <path d="m14.5 4-5 16"></path>
                </svg>
            </div>
            <h3 class="font-serif text-xl sm:text-2xl font-normal text-[#3D261E]">Department of Software Engineering (Group # 45)</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($softwareMembers as $member)
            <div class="p-6 sm:p-7 rounded-3xl bg-white/90 border border-[#E8DDCF] shadow-sm space-y-4 flex flex-col justify-between hover:shadow-md hover:-translate-y-1.5 hover:border-[#C97D36]/60 transition-all duration-300 group">
                <div class="space-y-4">
                    <!-- Top Info Strip: Role Pill + Roll Badge -->
                    <div class="flex items-center justify-between gap-2">
                        @if($member->badge)
                        <span class="text-[11px] text-[#5E7252] font-semibold px-2.5 py-0.5 rounded-xl bg-[#EEF3EB] border border-[#D4E0CD]">
                            {{ $member->badge }}
                        </span>
                        @else
                        <span></span>
                        @endif

                        @if($member->roll_no)
                        <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-[#FAF0E4] border border-[#EAD2B9] text-[#C97D36] font-mono font-bold tracking-wider shrink-0">
                            {{ $member->roll_no }}
                        </span>
                        @endif
                    </div>

                    <!-- Profile Header: Circle + Full Name + Full Tagline -->
                    <div class="flex items-center gap-3 pt-0.5">
                        <div class="w-11 h-11 rounded-full shrink-0 aspect-square bg-[#FAF0E4] border border-[#EAD2B9] text-[#C97D36] font-serif font-bold text-sm flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                            {{ $member->initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-base sm:text-[17px] font-medium text-[#3D261E] group-hover:text-[#C97D36] transition-colors leading-tight">
                                {{ $member->name }}
                            </h4>
                            <span class="text-[11.5px] sm:text-xs font-semibold text-[#C97D36] block mt-1 leading-tight">
                                {{ $member->role }}
                            </span>
                        </div>
                    </div>

                    <p class="text-xs sm:text-[13px] text-[#2A1F1B]/80 leading-relaxed pt-1">
                        <strong class="text-[#3D261E] font-semibold">Focus:</strong> {{ $member->focus }}
                    </p>

                    <!-- Skills Tags Loop -->
                    @if(!empty($member->tag_list))
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        @foreach($member->tag_list as $tag)
                        <span class="text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-[#FAF7F2] text-[#3D261E] border border-[#E8DDCF]">{{ $tag }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-[#E8DDCF]/80 text-[11px] text-[#2A1F1B]/65 flex items-center justify-between font-sans">
                    <span>{{ $member->institution }}</span>
                    <span class="font-semibold text-[#5E7252]">{{ $member->department }}</span>
                </div>
            </div>
            @empty
            <p class="col-span-3 text-xs text-stone-500 text-center py-6">No software engineering members added.</p>
            @endforelse
        </div>
    </div>

    <!-- 2. Nutrition & Food Science Group (Dynamic Database Loop Sorted by sort_order) -->
    <div class="space-y-6 pt-4">
        <div class="flex items-center gap-2.5">
            <div class="p-2 bg-[#EEF3EB] rounded-xl border border-[#D4E0CD] text-[#5E7252]">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2v6a2 2 0 0 0 .245.96l5.51 10.08A2 2 0 0 1 18 22H6a2 2 0 0 1-1.755-2.96l5.51-10.08A2 2 0 0 0 10 8V2"></path>
                    <path d="M6.453 15h11.094"></path>
                    <path d="M8.5 2h7"></path>
                </svg>
            </div>
            <h3 class="font-serif text-xl sm:text-2xl font-normal text-[#3D261E]">Department of Nutrition &amp; Food Science Team</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($nutritionMembers as $member)
            <div class="p-6 sm:p-7 rounded-3xl bg-white/90 border border-[#E8DDCF] shadow-sm space-y-4 flex flex-col justify-between hover:shadow-md hover:-translate-y-1.5 hover:border-[#5E7252]/60 transition-all duration-300 group">
                <div class="space-y-4">
                    @if($member->badge)
                    <div>
                        <span class="text-[11px] text-[#C97D36] font-semibold px-2.5 py-0.5 rounded-xl bg-[#FAF0E4] border border-[#EAD2B9] inline-block">
                            {{ $member->badge }}
                        </span>
                    </div>
                    @endif

                    <!-- Profile Header: Circle + Full Name + Full Tagline -->
                    <div class="flex items-center gap-3 pt-0.5">
                        <div class="w-11 h-11 rounded-full shrink-0 aspect-square bg-[#EEF3EB] border border-[#D4E0CD] text-[#5E7252] font-serif font-bold text-sm flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                            {{ $member->initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-base sm:text-[17px] font-medium text-[#3D261E] group-hover:text-[#5E7252] transition-colors leading-tight">
                                {{ $member->name }}
                            </h4>
                            <span class="text-[11.5px] sm:text-xs font-semibold text-[#5E7252] block mt-1 leading-tight">
                                {{ $member->role }}
                            </span>
                        </div>
                    </div>

                    <p class="text-xs sm:text-[13px] text-[#2A1F1B]/80 leading-relaxed pt-1">
                        <strong class="text-[#3D261E] font-semibold">Focus:</strong> {{ $member->focus }}
                    </p>

                    <!-- Skills Tags Loop -->
                    @if(!empty($member->tag_list))
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        @foreach($member->tag_list as $tag)
                        <span class="text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-[#FAF7F2] text-[#3D261E] border border-[#E8DDCF]">{{ $tag }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-[#E8DDCF]/80 text-[11px] text-[#2A1F1B]/65 flex items-center justify-between font-sans">
                    <span>{{ $member->institution }}</span>
                    <span class="font-semibold text-[#C97D36]">{{ $member->department }}</span>
                </div>
            </div>
            @empty
            <p class="col-span-3 text-xs text-stone-500 text-center py-6">No food science members added.</p>
            @endforelse
        </div>
    </div>
</div>