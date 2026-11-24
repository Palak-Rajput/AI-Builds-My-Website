@extends('layouts.app', ['title' => 'Dashboard - AI Builds My Website'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Top Hero Section -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-blue-900 text-white p-8 sm:p-12 shadow-2xl mb-12">
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-xs font-semibold mb-6">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-blue-300"></i>
                Websites.co.in Assignment Solution
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white mb-4 leading-tight font-heading">
                Turn any business footprint into a <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 via-sky-200 to-indigo-200">ready-to-publish website</span>.
            </h1>
            <p class="text-slate-300 text-base sm:text-lg mb-8 leading-relaxed">
                Feed in raw files (PDF brochures, price lists, photos), social links, and Google Business listings. Our AI extracts verified facts, handles edge conflicts, and crafts a responsive website you can edit, regenerate per section, and publish to a public URL.
            </p>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('builder.create') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl shadow-lg shadow-blue-600/30 hover:-translate-y-0.5 transition-all text-sm">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    <span>Build a New Website</span>
                </a>
                <a href="#quick-demos" class="inline-flex items-center gap-2 px-5 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl border border-white/10 transition-all text-sm backdrop-blur-sm">
                    <i data-lucide="play" class="w-4 h-4 text-sky-300"></i>
                    <span>Try Real Business Demos</span>
                </a>
            </div>
        </div>
        <div class="absolute right-0 top-0 bottom-0 w-1/3 bg-radial-gradient from-blue-500/10 to-transparent pointer-events-none"></div>
    </div>

    <!-- Quick Demo Showcase -->
    <div id="quick-demos" class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900 font-heading">One-Click Real Business Demos</h2>
                <p class="text-sm text-slate-500">Test the entire end-to-end pipeline instantly with verified real-world business scenarios</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200">
                2 Ready Scenarios
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Demo 1: Apex Dental Care -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold text-lg border border-sky-100">
                                <i data-lucide="activity" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900">Apex Dental Care</h3>
                                <p class="text-xs text-slate-500">Healthcare & Dentistry • Chicago, IL</p>
                            </div>
                        </div>
                        <span class="text-xs bg-emerald-100 text-emerald-800 font-medium px-2.5 py-0.5 rounded-full">PDF + Price List</span>
                    </div>
                    <p class="text-sm text-slate-600 mb-4">
                        Includes clinic brochure, dental cleaning & whitening price list, Google listing, and conflict resolution simulation between clinic phone numbers.
                    </p>
                    <div class="flex flex-wrap gap-2 text-xs text-slate-500 mb-6">
                        <span class="px-2 py-1 bg-slate-100 rounded">📄 Brochure PDF</span>
                        <span class="px-2 py-1 bg-slate-100 rounded">📊 Services CSV</span>
                        <span class="px-2 py-1 bg-slate-100 rounded">📍 Google Maps Link</span>
                    </div>
                </div>
                <form action="{{ route('builder.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="business_name" value="Apex Dental Care">
                    <input type="hidden" name="city" value="Chicago, IL">
                    <input type="hidden" name="phone" value="+1 (312) 555-0188">
                    <input type="hidden" name="email" value="contact@apexdentalchicago.com">
                    <input type="hidden" name="address" value="442 N Michigan Ave, Suite 600, Chicago, IL 60611">
                    <input type="hidden" name="website_url" value="https://apexdentalcare.example.com">
                    <input type="hidden" name="google_business_url" value="https://maps.google.com/?cid=apexdentalcare_chicago">
                    <input type="hidden" name="facebook_url" value="https://facebook.com/apexdentalcarechicago">
                    <input type="hidden" name="instagram_url" value="https://instagram.com/apexdentalchicago">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition-colors">
                        <i data-lucide="zap" class="w-4 h-4 text-amber-400"></i>
                        <span>Generate "Apex Dental Care" Site</span>
                    </button>
                </form>
            </div>

            <!-- Demo 2: Artisan Roast Cafe -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-lg border border-amber-100">
                                <i data-lucide="coffee" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900">Artisan Roast Cafe</h3>
                                <p class="text-xs text-slate-500">Specialty Coffee & Bakery • Seattle, WA</p>
                            </div>
                        </div>
                        <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2.5 py-0.5 rounded-full">Menu + Socials</span>
                    </div>
                    <p class="text-sm text-slate-600 mb-4">
                        Includes handcrafted breakfast & espresso menu, organic bakery price card, Instagram social footprint, and opening hours schedule.
                    </p>
                    <div class="flex flex-wrap gap-2 text-xs text-slate-500 mb-6">
                        <span class="px-2 py-1 bg-slate-100 rounded">☕ Specialty Drinks Menu</span>
                        <span class="px-2 py-1 bg-slate-100 rounded">🥐 Bakery Price Table</span>
                        <span class="px-2 py-1 bg-slate-100 rounded">📸 Instagram Gallery</span>
                    </div>
                </div>
                <form action="{{ route('builder.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="business_name" value="Artisan Roast Cafe">
                    <input type="hidden" name="city" value="Seattle, WA">
                    <input type="hidden" name="phone" value="+1 (206) 555-0142">
                    <input type="hidden" name="email" value="hello@artisanroastseattle.com">
                    <input type="hidden" name="address" value="1218 Pike St, Capitol Hill, Seattle, WA 98101">
                    <input type="hidden" name="website_url" value="https://artisanroast.example.com">
                    <input type="hidden" name="google_business_url" value="https://maps.google.com/?cid=artisanroast_seattle">
                    <input type="hidden" name="facebook_url" value="https://facebook.com/artisanroastseattle">
                    <input type="hidden" name="instagram_url" value="https://instagram.com/artisanroastcafe">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition-colors">
                        <i data-lucide="zap" class="w-4 h-4 text-amber-400"></i>
                        <span>Generate "Artisan Roast Cafe" Site</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Generated Websites Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-12">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-lg text-slate-900 font-heading">Your Generated Websites</h3>
                <p class="text-xs text-slate-500">All websites are saved in MySQL and can be edited, regenerated per section, and published.</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-700">
                {{ $businesses->count() }} {{ Str::plural('Site', $businesses->count()) }}
            </span>
        </div>

        @if($businesses->isEmpty())
            <div class="text-center py-16 px-4">
                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="globe" class="w-8 h-8"></i>
                </div>
                <h4 class="text-base font-bold text-slate-800 mb-1">No websites created yet</h4>
                <p class="text-sm text-slate-500 max-w-sm mx-auto mb-6">
                    Enter business details and files above, or click one of the quick demo buttons to generate your first website in seconds.
                </p>
                <a href="{{ route('builder.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-xl font-medium text-sm hover:bg-blue-700">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Create My First Website</span>
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3.5">Business & Location</th>
                            <th class="px-6 py-3.5">Category</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Guardrails / Edge Cases</th>
                            <th class="px-6 py-3.5">Views</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($businesses as $b)
                            @php $w = $b->website; @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $b->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $b->city ?: 'No city specified' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-medium">
                                        {{ $b->category ?: 'General' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($w && $w->is_published)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        @if($b->has_unresolved_conflicts)
                                            <span class="inline-flex items-center gap-1 text-xs text-amber-600 font-medium">
                                                <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                                                Conflict Needs Review
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-xs text-emerald-600 font-medium">
                                                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                                Facts Verified
                                            </span>
                                        @endif

                                        @if(!$b->is_disambiguated)
                                            <span class="inline-flex items-center gap-1 text-xs text-indigo-600 font-medium">
                                                <i data-lucide="git-branch" class="w-3.5 h-3.5"></i>
                                                Disambiguation Required
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs">
                                    {{ $w ? $w->views_count : 0 }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if($w)
                                            <a href="{{ route('builder.edit', $w->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-semibold transition-colors">
                                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                                <span>Open Editor</span>
                                            </a>
                                            <a href="{{ route('public.site', $w->slug) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg text-xs font-semibold transition-colors">
                                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                                <span>View Live</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Technical Architecture & Edge Cases Card -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-sm">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-2 font-bold text-slate-900 mb-2">
                <i data-lucide="database" class="w-4 h-4 text-blue-600"></i>
                <span>MySQL Persistence</span>
            </div>
            <p class="text-slate-500 text-xs leading-relaxed">
                Businesses, dynamic sections, media files, and lead capture inquiries stored cleanly in MySQL 8.0.
            </p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-2 font-bold text-slate-900 mb-2">
                <i data-lucide="shield-alert" class="w-4 h-4 text-amber-600"></i>
                <span>Conflict Engine</span>
            </div>
            <p class="text-slate-500 text-xs leading-relaxed">
                Detects conflicting phone numbers or addresses across sources and prompts user for one-click resolution.
            </p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-2 font-bold text-slate-900 mb-2">
                <i data-lucide="lock" class="w-4 h-4 text-indigo-600"></i>
                <span>Prompt Injection Filter</span>
            </div>
            <p class="text-slate-500 text-xs leading-relaxed">
                Scans uploaded PDFs/text for malicious instructions, neutralizing directives and isolating raw facts.
            </p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-2 font-bold text-slate-900 mb-2">
                <i data-lucide="refresh-cw" class="w-4 h-4 text-emerald-600"></i>
                <span>Zero Downtime Fallback</span>
            </div>
            <p class="text-slate-500 text-xs leading-relaxed">
                Gracefully generates websites even if Gemini AI rate limits or goes offline with smart rule-based templating.
            </p>
        </div>
    </div>
</div>
@endsection
