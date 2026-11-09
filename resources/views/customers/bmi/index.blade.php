@extends('layouts.customers')

@section('title', 'BMI Calculator')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="text-center mb-10">
            <p class="font-heading text-xs uppercase tracking-[0.2em] text-[var(--fe-emerald-dk)] mb-2">Free Tool</p>
            <h1 class="font-display text-4xl sm:text-5xl">BMI Calculator</h1>
            <p class="text-sm text-[var(--fe-ink)]/50 mt-3 max-w-md mx-auto">Get a quick estimate of your Body Mass Index to
                guide your training and nutrition goals.</p>
        </div>

        <div x-data="{
            unit: 'ftkg',
            heightCm: '',
            weightKg: '',
            heightFt: '',
            heightIn: '',
            weightLb: '',
            get bmi() {
                let h, w;
                if (this.unit === 'ftkg') {
                    h = ((parseFloat(this.heightFt) || 0) * 12 + (parseFloat(this.heightIn) || 0)) * 0.0254;
                    w = parseFloat(this.weightKg);
                } else {
                    h = parseFloat(this.heightCm) / 100;
                    w = (parseFloat(this.weightLb) || 0) * 0.453592;
                }
                if (!h || !w || h <= 0 || w <= 0) return null;
                return w / (h * h);
            },
            get category() {
                if (this.bmi === null) return null;
                if (this.bmi < 18.5) return { label: 'Underweight', color: 'var(--fe-blue)', bg: 'var(--fe-blue-100)' };
                if (this.bmi < 25) return { label: 'Normal', color: 'var(--fe-emerald-dk)', bg: 'var(--fe-emerald-100)' };
                if (this.bmi < 30) return { label: 'Overweight', color: '#D97706', bg: '#FFFBEB' };
                return { label: 'Obese', color: 'var(--fe-red)', bg: '#FEF2F2' };
            }
        }" class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden">

            <div class="grid grid-cols-1 lg:grid-cols-2">

                {{-- ================= INPUTS ================= --}}
                <div class="p-6 sm:p-8 border-b lg:border-b-0 lg:border-r border-[var(--fe-line)]">

                    {{-- Unit toggle --}}
                    <div class="flex items-center bg-[var(--fe-cloud)] rounded-xl p-1 mb-6 w-fit">
                        <button type="button" @click="unit = 'ftkg'"
                            :class="unit === 'ftkg' ? 'bg-[var(--fe-ink)] text-white' : 'text-[var(--fe-ink)]/50'"
                            class="px-4 h-9 rounded-lg text-xs font-heading font-medium transition">Height ft/in &middot;
                            Weight kg</button>
                        <button type="button" @click="unit = 'cmlb'"
                            :class="unit === 'cmlb' ? 'bg-[var(--fe-ink)] text-white' : 'text-[var(--fe-ink)]/50'"
                            class="px-4 h-9 rounded-lg text-xs font-heading font-medium transition">Height cm &middot;
                            Weight lb</button>
                    </div>

                    {{-- ft + kg inputs --}}
                    <div x-show="unit === 'ftkg'" class="space-y-5">
                        <div>
                            <label class="block font-heading text-sm font-medium mb-2">Height</label>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="number" x-model="heightFt" min="0" placeholder="ft"
                                    class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm">
                                <input type="number" x-model="heightIn" min="0" placeholder="in"
                                    class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block font-heading text-sm font-medium mb-2">Weight (kg)</label>
                            <input type="number" x-model="weightKg" min="0" placeholder="e.g. 70"
                                class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm">
                        </div>
                    </div>

                    {{-- cm + lb inputs --}}
                    <div x-show="unit === 'cmlb'" x-cloak class="space-y-5">
                        <div>
                            <label class="block font-heading text-sm font-medium mb-2">Height (cm)</label>
                            <input type="number" x-model="heightCm" min="0" placeholder="e.g. 175"
                                class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm">
                        </div>
                        <div>
                            <label class="block font-heading text-sm font-medium mb-2">Weight (lb)</label>
                            <input type="number" x-model="weightLb" min="0" placeholder="e.g. 154"
                                class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm">
                        </div>
                    </div>

                    <p class="text-xs text-[var(--fe-ink)]/40 mt-6 flex items-start gap-2">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        BMI is a general screening tool, not a diagnosis. Consult a professional for personalized advice.
                    </p>
                </div>

                {{-- ================= RESULT ================= --}}
                <div class="p-6 sm:p-8 bg-[var(--fe-cloud)] flex flex-col items-center justify-center text-center">
                    <template x-if="bmi === null">
                        <div class="text-[var(--fe-ink)]/40">
                            <svg class="w-12 h-12 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 7h6m0 10v-3m-3 3v-6m-3 6v-9m12 9V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2z" />
                            </svg>
                            <p class="font-heading text-sm">Enter your height and weight to see your BMI.</p>
                        </div>
                    </template>

                    <template x-if="bmi !== null">
                        <div>
                            <p class="font-heading text-[11px] uppercase tracking-widest text-[var(--fe-ink)]/40 mb-2">Your
                                BMI</p>
                            <p class="font-display text-6xl mb-4" x-text="bmi.toFixed(1)"></p>
                            <span class="inline-flex px-4 py-1.5 rounded-full font-heading text-sm font-semibold"
                                :style="`background:${category.bg}; color:${category.color}`"
                                x-text="category.label"></span>

                            {{-- BMI scale bar --}}
                            <div class="mt-8 w-full max-w-xs">
                                <div class="h-2 rounded-full overflow-hidden flex">
                                    <div class="flex-1" style="background:var(--fe-blue)"></div>
                                    <div class="flex-1" style="background:var(--fe-emerald)"></div>
                                    <div class="flex-1" style="background:#D97706"></div>
                                    <div class="flex-1" style="background:var(--fe-red)"></div>
                                </div>
                                <div class="flex justify-between text-[10px] text-[var(--fe-ink)]/40 mt-1.5 font-heading">
                                    <span>18.5</span><span>25</span><span>30</span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- ================= CROSS-LINK TO FUTURE AI GOAL MATCHER ================= --}}
        <div
            class="mt-6 bg-white rounded-2xl border border-[var(--fe-line)] p-6 flex items-center justify-between gap-4 flex-col sm:flex-row text-center sm:text-left">
            <div>
                <p class="font-heading font-semibold text-sm mb-1">Want a plan built around your BMI?</p>
                <p class="text-xs text-[var(--fe-ink)]/50">Try the AI Fitness Goal Matcher — coming soon.</p>
            </div>
            {{-- Future route: customer.goal-matcher.index --}}
            <a href="{{ route("fitness-matcher.index") }}"
                class="px-5 h-11 flex items-center justify-center rounded-xl bg-[var(--fe-ink)] text-white font-heading text-sm hover:bg-[var(--fe-charcoal)] transition shrink-0">
                Explore Goal Matcher
            </a>
        </div>
    </div>
@endsection
