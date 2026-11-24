@extends('layouts.app', ['title' => 'Create Website - AI Builds My Website'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="createForm()">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('builder.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-3 transition-colors">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Back to Dashboard</span>
        </a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight font-heading">
            Share what you have. We build the rest.
        </h1>
        <p class="text-slate-500 text-sm mt-1">
            Provide any mix of business information, links, and uploaded files. Our system synthesizes everything into a publishable website.
        </p>
    </div>

    <!-- Quick Preset Buttons -->
    <div class="bg-indigo-50/70 border border-indigo-100 rounded-2xl p-4 mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold text-xs">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
            </div>
            <div>
                <h4 class="text-xs font-bold text-indigo-950 uppercase tracking-wider">Fast Test Preloads</h4>
                <p class="text-xs text-indigo-700">Fill this form instantly with realistic business data</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" @click="loadPreset('dental')" class="px-3 py-1.5 bg-white text-indigo-700 hover:bg-indigo-600 hover:text-white rounded-lg border border-indigo-200 text-xs font-semibold transition-colors shadow-sm">
                🦷 Apex Dental (Chicago)
            </button>
            <button type="button" @click="loadPreset('cafe')" class="px-3 py-1.5 bg-white text-indigo-700 hover:bg-indigo-600 hover:text-white rounded-lg border border-indigo-200 text-xs font-semibold transition-colors shadow-sm">
                ☕ Artisan Roast Cafe (Seattle)
            </button>
            <button type="button" @click="loadPreset('plumbing')" class="px-3 py-1.5 bg-white text-indigo-700 hover:bg-indigo-600 hover:text-white rounded-lg border border-indigo-200 text-xs font-semibold transition-colors shadow-sm">
                🔧 ProFlow Plumbing (Austin)
            </button>
        </div>
    </div>

    <!-- Main Form -->
    <form action="{{ route('builder.store') }}" method="POST" enctype="multipart/form-data" @submit="isSubmitting = true" class="space-y-8 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm relative">
        @csrf

        <!-- Section 1: Business Basics -->
        <div>
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 mb-5 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
                <span>Business Identification</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Business Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="business_name" x-model="formData.business_name" required placeholder="e.g. Apex Dental Care"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        City & State / Region
                    </label>
                    <input type="text" name="city" x-model="formData.city" placeholder="e.g. Chicago, IL"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Primary Phone
                    </label>
                    <input type="text" name="phone" x-model="formData.phone" placeholder="e.g. +1 (312) 555-0188"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Contact Email
                    </label>
                    <input type="email" name="email" x-model="formData.email" placeholder="e.g. contact@business.com"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Full Street Address
                    </label>
                    <input type="text" name="address" x-model="formData.address" placeholder="e.g. 442 N Michigan Ave, Suite 600, Chicago, IL 60611"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>
            </div>
        </div>

        <!-- Section 2: Online Footprint & Social Links -->
        <div>
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 mb-5 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">2</span>
                <span>Online Presence & Social Links</span>
                <span class="text-xs font-normal text-slate-500 ml-auto">We scrape & extract verified public facts</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-red-500"></i>
                        <span>Google Business / Maps URL</span>
                    </label>
                    <input type="url" name="google_business_url" x-model="formData.google_business_url" placeholder="https://maps.google.com/?cid=..."
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="globe" class="w-3.5 h-3.5 text-blue-500"></i>
                        <span>Existing Website URL (if any)</span>
                    </label>
                    <input type="url" name="website_url" x-model="formData.website_url" placeholder="https://example.com"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="instagram" class="w-3.5 h-3.5 text-pink-600"></i>
                        <span>Instagram Profile URL</span>
                    </label>
                    <input type="url" name="instagram_url" x-model="formData.instagram_url" placeholder="https://instagram.com/profile"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="facebook" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Facebook Page URL</span>
                    </label>
                    <input type="url" name="facebook_url" x-model="formData.facebook_url" placeholder="https://facebook.com/page"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="linkedin" class="w-3.5 h-3.5 text-sky-700"></i>
                        <span>LinkedIn Company URL</span>
                    </label>
                    <input type="url" name="linkedin_url" x-model="formData.linkedin_url" placeholder="https://linkedin.com/company/name"
                        class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>
            </div>
        </div>

        <!-- Section 3: Upload Documents, Price Lists & Photos -->
        <div>
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 mb-5 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">3</span>
                <span>Upload Documents & Photos</span>
                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 ml-auto">PDF, CSV, TXT, Images</span>
            </h3>

            <div class="border-2 border-dashed border-slate-300 hover:border-blue-500 transition-colors rounded-2xl p-6 text-center cursor-pointer bg-slate-50/50 hover:bg-blue-50/20"
                 @click="$refs.fileInput.click()">
                <input type="file" x-ref="fileInput" name="files[]" multiple
                       @change="handleFileChange($event)"
                       class="hidden" accept=".pdf,.csv,.txt,.png,.jpg,.jpeg,.webp">

                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="upload-cloud" class="w-6 h-6"></i>
                </div>
                <p class="text-sm font-semibold text-slate-800 mb-1">
                    Click to browse files or drag and drop
                </p>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    Upload price lists (CSV/TXT), clinic brochures/menus (PDF), business logos, or photos. Prompt injection defenses will actively sanitize files.
                </p>

                <!-- Selected files display -->
                <template x-if="selectedFileNames.length > 0">
                    <div class="mt-4 pt-4 border-t border-slate-200 text-left">
                        <div class="text-xs font-bold text-slate-700 mb-2">Selected Files (<span x-text="selectedFileNames.length"></span>):</div>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="name in selectedFileNames" :key="name">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-100 text-blue-800 text-xs font-medium">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                    <span x-text="name"></span>
                                </span>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                <span>Strict Hallucination Prevention & Prompt Defense Active</span>
            </div>

            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg shadow-blue-600/30 hover:-translate-y-0.5 transition-all text-sm">
                <i data-lucide="wand-2" class="w-4 h-4"></i>
                <span>Generate My Website</span>
            </button>
        </div>

        <!-- Animated Loading Overlay while generating -->
        <div x-show="isSubmitting" x-cloak class="absolute inset-0 bg-white/95 backdrop-blur-sm rounded-3xl z-50 flex flex-col items-center justify-center p-6 text-center">
            <div class="w-16 h-16 rounded-full border-4 border-blue-600 border-t-transparent animate-spin mb-6"></div>
            <h3 class="text-xl font-bold text-slate-900 mb-2 font-heading">AI Is Building Your Website</h3>
            <p class="text-sm text-slate-500 max-w-md mb-6">
                Reading documents, analyzing online links, verifying facts against hallucinations, and composing 10 responsive website sections...
            </p>
            <div class="w-full max-w-xs bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-blue-600 h-full rounded-full animate-pulse" style="width: 75%"></div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function createForm() {
        return {
            isSubmitting: false,
            selectedFileNames: [],
            formData: {
                business_name: '',
                city: '',
                phone: '',
                email: '',
                address: '',
                website_url: '',
                google_business_url: '',
                facebook_url: '',
                instagram_url: '',
                linkedin_url: '',
            },
            handleFileChange(event) {
                const files = event.target.files;
                this.selectedFileNames = [];
                for (let i = 0; i < files.length; i++) {
                    this.selectedFileNames.push(files[i].name);
                }
            },
            loadPreset(type) {
                if (type === 'dental') {
                    this.formData.business_name = 'Apex Dental Care';
                    this.formData.city = 'Chicago, IL';
                    this.formData.phone = '+1 (312) 555-0188';
                    this.formData.email = 'contact@apexdentalchicago.com';
                    this.formData.address = '442 N Michigan Ave, Suite 600, Chicago, IL 60611';
                    this.formData.website_url = 'https://apexdentalcare.example.com';
                    this.formData.google_business_url = 'https://maps.google.com/?cid=apexdentalcare_chicago';
                    this.formData.facebook_url = 'https://facebook.com/apexdentalcarechicago';
                    this.formData.instagram_url = 'https://instagram.com/apexdentalchicago';
                    this.formData.linkedin_url = 'https://linkedin.com/company/apex-dental-care';
                } else if (type === 'cafe') {
                    this.formData.business_name = 'Artisan Roast Cafe';
                    this.formData.city = 'Seattle, WA';
                    this.formData.phone = '+1 (206) 555-0142';
                    this.formData.email = 'hello@artisanroastseattle.com';
                    this.formData.address = '1218 Pike St, Capitol Hill, Seattle, WA 98101';
                    this.formData.website_url = 'https://artisanroast.example.com';
                    this.formData.google_business_url = 'https://maps.google.com/?cid=artisanroast_seattle';
                    this.formData.facebook_url = 'https://facebook.com/artisanroastseattle';
                    this.formData.instagram_url = 'https://instagram.com/artisanroastcafe';
                    this.formData.linkedin_url = '';
                } else if (type === 'plumbing') {
                    this.formData.business_name = 'ProFlow Plumbing & Rooter';
                    this.formData.city = 'Austin, TX';
                    this.formData.phone = '+1 (512) 555-0199';
                    this.formData.email = 'service@proflowaustin.com';
                    this.formData.address = '8120 Research Blvd, Suite 104, Austin, TX 78758';
                    this.formData.website_url = 'https://proflowaustin.example.com';
                    this.formData.google_business_url = 'https://maps.google.com/?cid=proflow_austin';
                    this.formData.facebook_url = 'https://facebook.com/proflowaustin';
                    this.formData.instagram_url = '';
                    this.formData.linkedin_url = '';
                }
            }
        };
    }
</script>
@endpush
@endsection
