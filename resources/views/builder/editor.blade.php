@extends('layouts.app', ['title' => 'Editor: ' . $website->title])

@section('content')
<div class="h-[calc(100vh-4rem)] flex flex-col bg-slate-100 overflow-hidden" x-data="websiteEditor()">
    <!-- Top Action Bar -->
    <header class="bg-white border-b border-slate-200 px-4 py-2.5 flex items-center justify-between shrink-0 z-30">
        <div class="flex items-center gap-3">
            <a href="{{ route('builder.index') }}" class="p-1.5 text-slate-500 hover:text-slate-800 rounded-lg hover:bg-slate-100">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-bold text-slate-900 truncate max-w-xs sm:max-w-md">{{ $website->title }}</h2>
                    <span class="text-xs px-2 py-0.5 rounded-full font-semibold"
                          :class="isPublished ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                          x-text="isPublished ? 'Published' : 'Draft'"></span>
                </div>
                <div class="text-[11px] text-slate-500 flex items-center gap-2">
                    <span>Category: {{ $website->business->category ?: 'General' }}</span>
                    <span>•</span>
                    <span>City: {{ $website->business->city ?: 'Not specified' }}</span>
                </div>
            </div>
        </div>

        <!-- Viewport Switcher -->
        <div class="hidden md:flex items-center gap-1 bg-slate-100 p-1 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">
            <button type="button" @click="viewport = 'desktop'" :class="viewport === 'desktop' ? 'bg-white text-blue-600 shadow-sm' : 'hover:text-slate-900'" class="px-2.5 py-1 rounded-lg flex items-center gap-1.5 transition-all">
                <i data-lucide="monitor" class="w-3.5 h-3.5"></i>
                <span>Desktop</span>
            </button>
            <button type="button" @click="viewport = 'tablet'" :class="viewport === 'tablet' ? 'bg-white text-blue-600 shadow-sm' : 'hover:text-slate-900'" class="px-2.5 py-1 rounded-lg flex items-center gap-1.5 transition-all">
                <i data-lucide="tablet" class="w-3.5 h-3.5"></i>
                <span>Tablet</span>
            </button>
            <button type="button" @click="viewport = 'mobile'" :class="viewport === 'mobile' ? 'bg-white text-blue-600 shadow-sm' : 'hover:text-slate-900'" class="px-2.5 py-1 rounded-lg flex items-center gap-1.5 transition-all">
                <i data-lucide="smartphone" class="w-3.5 h-3.5"></i>
                <span>Mobile</span>
            </button>
        </div>

        <!-- Top Right Actions -->
        <div class="flex items-center gap-2">
            <button type="button" @click="reloadIframe()" class="p-2 text-slate-500 hover:text-slate-800 rounded-lg hover:bg-slate-100 text-xs font-medium" title="Reload Preview">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
            </button>

            <a :href="publicUrl" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                <span>View Live</span>
            </a>

            <template x-if="!isPublished">
                <button type="button" @click="publishWebsite()" class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm hover:shadow transition-all">
                    <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                    <span>Publish Website</span>
                </button>
            </template>

            <template x-if="isPublished">
                <button type="button" @click="unpublishWebsite()" class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold text-amber-800 bg-amber-100 hover:bg-amber-200 rounded-lg transition-colors">
                    <i data-lucide="eye-off" class="w-3.5 h-3.5"></i>
                    <span>Unpublish (Draft)</span>
                </button>
            </template>
        </div>
    </header>

    <!-- Edge Cases Notification Alert Bar -->
    @if($website->business->has_unresolved_conflicts || !$website->business->is_disambiguated)
        <div class="bg-amber-50 border-b border-amber-200 px-4 py-2 flex flex-wrap items-center justify-between text-xs text-amber-900 shrink-0 gap-2">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
                <span class="font-bold">Edge Cases Detected:</span>
                @if($website->business->has_unresolved_conflicts)
                    <span>Sources disagree on phone/address (Golden Rule verification required).</span>
                @endif
                @if(!$website->business->is_disambiguated)
                    <span>Multiple businesses with similar names identified in web search.</span>
                @endif
            </div>

            <div class="flex items-center gap-2">
                @if($website->business->has_unresolved_conflicts)
                    <button type="button" @click="showConflictModal = true" class="px-2.5 py-1 bg-amber-600 hover:bg-amber-700 text-white rounded font-bold shadow-xs">
                        Resolve Conflicts
                    </button>
                @endif
                @if(!$website->business->is_disambiguated)
                    <button type="button" @click="showDisambiguationModal = true" class="px-2.5 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded font-bold shadow-xs">
                        Select Exact Location
                    </button>
                @endif
            </div>
        </div>
    @endif

    <!-- Workspace: Sidebar (Sections & Facts) + Live Preview Iframe -->
    <div class="flex-1 flex overflow-hidden">
        <!-- Left Sidebar -->
        <aside class="w-full md:w-96 bg-white border-r border-slate-200 flex flex-col shrink-0 h-full z-20">
            <!-- Sidebar Tabs -->
            <div class="flex border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 shrink-0">
                <button type="button" @click="activeTab = 'sections'" :class="activeTab === 'sections' ? 'bg-white text-blue-600 border-b-2 border-blue-600' : 'hover:text-slate-900'" class="flex-1 py-2.5 px-3 text-center">
                    Sections ({{ $website->sections->count() }})
                </button>
                <button type="button" @click="activeTab = 'facts'" :class="activeTab === 'facts' ? 'bg-white text-blue-600 border-b-2 border-blue-600' : 'hover:text-slate-900'" class="flex-1 py-2.5 px-3 text-center flex items-center justify-center gap-1">
                    <span>Facts</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </button>
                <button type="button" @click="activeTab = 'theme'" :class="activeTab === 'theme' ? 'bg-white text-blue-600 border-b-2 border-blue-600' : 'hover:text-slate-900'" class="flex-1 py-2.5 px-3 text-center">
                    Theme
                </button>
                <button type="button" @click="activeTab = 'audit'" :class="activeTab === 'audit' ? 'bg-white text-blue-600 border-b-2 border-blue-600' : 'hover:text-slate-900'" class="flex-1 py-2.5 px-3 text-center">
                    Audit
                </button>
            </div>

            <!-- Tab 1: Sections Manager -->
            <div x-show="activeTab === 'sections'" class="flex-1 overflow-y-auto p-4 space-y-3">
                <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">
                    Drag / Reorder, Edit & AI-Regenerate Sections
                </div>

                @foreach($website->sections as $sec)
                    <div class="bg-white rounded-xl border border-slate-200 p-3 hover:border-blue-400 transition-all shadow-xs"
                         x-data="{ expanded: false, isVisible: {{ $sec->is_visible ? 'true' : 'false' }} }">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-500 font-mono text-[10px] flex items-center justify-center font-bold">
                                    {{ $sec->order }}
                                </span>
                                <div class="truncate">
                                    <div class="font-bold text-xs text-slate-800 capitalize truncate">
                                        {{ $sec->section_type }}: {{ $sec->title ?: 'Untitled' }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 truncate">
                                        {{ $sec->subtitle ?: 'Standard layout' }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-1 shrink-0">
                                <!-- Visibility Toggle -->
                                <button type="button" @click="toggleVisibility({{ $sec->id }}); isVisible = !isVisible"
                                        class="p-1 rounded hover:bg-slate-100 text-slate-400 hover:text-slate-700"
                                        :title="isVisible ? 'Hide Section' : 'Show Section'">
                                    <i data-lucide="eye" x-show="isVisible" class="w-3.5 h-3.5 text-blue-600"></i>
                                    <i data-lucide="eye-off" x-show="!isVisible" class="w-3.5 h-3.5 text-slate-400"></i>
                                </button>

                                <!-- AI Regenerate Button -->
                                <button type="button" @click="openRegenerateModal({{ $sec->id }}, '{{ $sec->section_type }}', '{{ addslashes($sec->title ?? '') }}')"
                                        class="p-1 rounded hover:bg-purple-50 text-purple-600" title="Regenerate Section with AI">
                                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                </button>

                                <!-- Expand / Edit Toggle -->
                                <button type="button" @click="expanded = !expanded" class="p-1 rounded hover:bg-slate-100 text-slate-400 hover:text-slate-700">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="expanded ? 'rotate-180' : ''"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Expanded Inline Edit Form -->
                        <div x-show="expanded" x-collapse class="mt-3 pt-3 border-t border-slate-100 space-y-2 text-xs">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase">Section Title</label>
                                <input type="text" id="title_{{ $sec->id }}" value="{{ $sec->title }}"
                                       class="w-full text-xs rounded-lg border-slate-200 mt-0.5">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase">Subtitle</label>
                                <input type="text" id="subtitle_{{ $sec->id }}" value="{{ $sec->subtitle }}"
                                       class="w-full text-xs rounded-lg border-slate-200 mt-0.5">
                            </div>

                            <div class="flex items-center justify-between pt-2">
                                <span class="text-[10px] text-slate-400">Section Type: <strong class="capitalize">{{ $sec->section_type }}</strong></span>
                                <button type="button" @click="saveSection({{ $sec->id }})" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold text-xs">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tab 2: Facts & Manifest (Golden Rule Compliance) -->
            <div x-show="activeTab === 'facts'" class="flex-1 overflow-y-auto p-4 space-y-4 text-xs">
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3 text-emerald-900">
                    <div class="flex items-center gap-1.5 font-bold mb-1">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                        <span>Golden Rule: Verified Facts Only</span>
                    </div>
                    <p class="text-[11px] text-emerald-800 leading-relaxed">
                        The AI engine is constrained to never invent facts. Below is the transparent audit of what was verified from your files and what was left open for clarification.
                    </p>
                </div>

                @php $manifest = $website->business->facts_manifest ?? []; @endphp

                <!-- Verified Facts -->
                <div>
                    <h4 class="font-bold text-slate-800 uppercase tracking-wider text-[11px] mb-2 flex items-center gap-1.5">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i>
                        <span>Verified Facts Found ({{ count($manifest['verified_facts'] ?? []) }})</span>
                    </h4>
                    <ul class="space-y-1.5">
                        @forelse($manifest['verified_facts'] ?? [] as $fact)
                            <li class="bg-slate-50 border border-slate-200 rounded-lg p-2 text-slate-700">
                                {{ $fact }}
                            </li>
                        @empty
                            <li class="text-slate-400 italic">No specific facts manifest logged.</li>
                        @endforelse
                    </ul>
                </div>

                <!-- Gaps / Missing Info -->
                @if(!empty($manifest['assumptions_or_gaps']))
                    <div>
                        <h4 class="font-bold text-slate-800 uppercase tracking-wider text-[11px] mb-2 flex items-center gap-1.5">
                            <i data-lucide="help-circle" class="w-3.5 h-3.5 text-amber-600"></i>
                            <span>Gaps / Unspecified Details ({{ count($manifest['assumptions_or_gaps']) }})</span>
                        </h4>
                        <ul class="space-y-1.5">
                            @foreach($manifest['assumptions_or_gaps'] as $gap)
                                <li class="bg-amber-50 border border-amber-200 rounded-lg p-2 text-amber-800">
                                    {{ $gap }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Clarifications Needed -->
                @if(!empty($manifest['clarifications_for_user']))
                    <div>
                        <h4 class="font-bold text-slate-800 uppercase tracking-wider text-[11px] mb-2 flex items-center gap-1.5">
                            <i data-lucide="message-square" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Recommended Clarifications</span>
                        </h4>
                        <ul class="space-y-1.5">
                            @foreach($manifest['clarifications_for_user'] as $q)
                                <li class="bg-blue-50 border border-blue-200 rounded-lg p-2 text-blue-800">
                                    {{ $q }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Tab 3: Design & Theme Customizer -->
            <div x-show="activeTab === 'theme'" class="flex-1 overflow-y-auto p-4 space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-2">Theme Palette</label>
                    <select x-model="themeConfig.theme" @change="saveTheme()" class="w-full text-xs rounded-xl border-slate-300">
                        <option value="modern">Modern Professional (Sky / Teal)</option>
                        <option value="corporate">Corporate Trust (Deep Blue / Gold)</option>
                        <option value="warm">Warm Artisanal (Amber / Espresso)</option>
                        <option value="vibrant">Vibrant Dynamic (Indigo / Rose)</option>
                        <option value="minimal">Minimal Clean (Slate / Charcoal)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Primary Color</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="themeConfig.primary_color" @change="saveTheme()" class="w-8 h-8 rounded border border-slate-300 p-0.5 cursor-pointer">
                            <span class="font-mono text-[11px]" x-text="themeConfig.primary_color"></span>
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Secondary Color</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="themeConfig.secondary_color" @change="saveTheme()" class="w-8 h-8 rounded border border-slate-300 p-0.5 cursor-pointer">
                            <span class="font-mono text-[11px]" x-text="themeConfig.secondary_color"></span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-2">Typography Font Pairing</label>
                    <select x-model="themeConfig.font_family" @change="saveTheme()" class="w-full text-xs rounded-xl border-slate-300">
                        <option value="Inter, sans-serif">Inter (Modern & Clean)</option>
                        <option value="Poppins, sans-serif">Poppins (Friendly & Bold)</option>
                        <option value="'Playfair Display', serif">Playfair Display (Elegant & Classic)</option>
                    </select>
                </div>
            </div>

            <!-- Tab 4: Audit Logs & Edge Diagnostics -->
            <div x-show="activeTab === 'audit'" class="flex-1 overflow-y-auto p-4 space-y-3 text-xs">
                <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">
                    Generation Audit Trail
                </div>

                @foreach($website->business->auditLogs as $log)
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-2.5">
                        <div class="flex items-center justify-between font-bold text-slate-800 mb-1">
                            <span class="capitalize">{{ str_replace('_', ' ', $log->action) }}</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded uppercase font-mono
                                {{ $log->status === 'success' ? 'bg-emerald-100 text-emerald-800' : ($log->status === 'warning' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                                {{ $log->status }}
                            </span>
                        </div>
                        <div class="text-[11px] text-slate-500 font-mono">
                            {{ json_encode($log->details) }}
                        </div>
                        <div class="text-[10px] text-slate-400 mt-1">
                            {{ $log->created_at->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>

        <!-- Right Pane: Responsive Preview Frame -->
        <main class="flex-1 flex flex-col items-center justify-center p-3 sm:p-6 overflow-hidden bg-slate-200/70">
            <div class="h-full w-full flex items-center justify-center">
                <div class="h-full bg-white rounded-2xl shadow-xl border border-slate-300/80 overflow-hidden flex flex-col transition-all duration-300"
                     :style="viewportStyles">
                    <!-- Browser Chrome Bar -->
                    <div class="bg-slate-100 border-b border-slate-200 px-3 py-1.5 flex items-center gap-2 shrink-0">
                        <div class="flex items-center gap-1.5">
                            <div class="w-2.5 h-2.5 rounded-full bg-red-400"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-emerald-400"></div>
                        </div>
                        <div class="flex-1 max-w-sm mx-auto bg-white border border-slate-200 rounded-md px-2.5 py-0.5 text-[11px] text-slate-500 font-mono truncate text-center">
                            {{ url('/site/' . $website->slug) }}
                        </div>
                    </div>

                    <!-- Iframe Rendering Live Website -->
                    <iframe x-ref="siteIframe" src="{{ route('public.site', ['slug' => $website->slug, 'preview' => 1]) }}"
                            class="w-full flex-1 border-0"></iframe>
                </div>
            </div>
        </main>
    </div>

    <!-- AI Section Regeneration Modal -->
    <div x-show="showRegenerateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200" @click.outside="showRegenerateModal = false">
            <div class="flex items-center gap-2.5 text-purple-700 font-bold mb-3">
                <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                </div>
                <span>Regenerate Section with AI</span>
            </div>
            <h3 class="font-bold text-base text-slate-900 mb-1" x-text="'Refine ' + activeRegenType + ' section'"></h3>
            <p class="text-xs text-slate-500 mb-4">
                Tell the AI how you want this specific section improved. Verified business facts will be respected.
            </p>

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Your Instructions</label>
                <textarea x-model="regenInstruction" rows="3" placeholder="e.g. Highlight our 20% opening discount, make the copy punchier for families, and emphasize free consultations."
                          class="w-full text-xs rounded-xl border-slate-300"></textarea>
            </div>

            <!-- Quick Suggestions -->
            <div class="flex flex-wrap gap-1.5 mb-6">
                <button type="button" @click="regenInstruction = 'Make the copy more persuasive and emphasize customer trust.'" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 rounded text-[10px] text-slate-600">
                    💡 More Persuasive
                </button>
                <button type="button" @click="regenInstruction = 'Add a clear weekend special discount offer to the items.'" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 rounded text-[10px] text-slate-600">
                    💡 Weekend Special
                </button>
                <button type="button" @click="regenInstruction = 'Shorten the copy into concise, bulleted high-impact highlights.'" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 rounded text-[10px] text-slate-600">
                    💡 Bulleted & Concise
                </button>
            </div>

            <div class="flex items-center justify-end gap-2">
                <button type="button" @click="showRegenerateModal = false" class="px-4 py-2 text-xs font-medium text-slate-600 hover:text-slate-800">
                    Cancel
                </button>
                <button type="button" @click="submitSectionRegenerate()" :disabled="isRegenerating" class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl flex items-center gap-2 shadow-sm">
                    <span x-show="!isRegenerating">Regenerate Now</span>
                    <span x-show="isRegenerating">Regenerating...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Conflict Resolver Modal (Sources Disagreement Edge Case) -->
    <div x-show="showConflictModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl border border-slate-200" @click.outside="showConflictModal = false">
            <div class="flex items-center gap-2.5 text-amber-700 font-bold mb-3">
                <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
                </div>
                <span>Conflict Resolution Engine (Golden Rule)</span>
            </div>
            <h3 class="font-bold text-base text-slate-900 mb-1">Disagreement Detected Between Sources</h3>
            <p class="text-xs text-slate-500 mb-6">
                Because we never invent facts, please choose the correct information to publish on your website.
            </p>

            <div class="space-y-4 mb-6">
                @foreach($website->business->conflicts ?? [] as $conflict)
                    @if(($conflict['status'] ?? 'unresolved') === 'unresolved')
                        <div class="p-4 bg-amber-50/60 border border-amber-200 rounded-xl">
                            <div class="font-bold text-xs text-amber-950 mb-1">{{ $conflict['label'] }}</div>
                            <p class="text-xs text-amber-800 mb-3">{{ $conflict['question'] }}</p>

                            <div class="space-y-2">
                                @foreach($conflict['options'] ?? [] as $opt)
                                    <div class="flex items-center justify-between p-2.5 bg-white rounded-lg border border-amber-200">
                                        <div>
                                            <div class="font-bold text-xs text-slate-900">{{ is_array($opt['value']) ? json_encode($opt['value']) : $opt['value'] }}</div>
                                            <div class="text-[10px] text-slate-400">Source: {{ $opt['source_description'] ?? 'Found in uploads' }}</div>
                                        </div>
                                        <button type="button" @click="resolveConflict('{{ $conflict['id'] }}', '{{ is_array($opt['value']) ? json_encode($opt['value']) : $opt['value'] }}')"
                                                class="px-3 py-1 bg-amber-600 hover:bg-amber-700 text-white rounded text-xs font-semibold">
                                            Select This
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="flex justify-end">
                <button type="button" @click="showConflictModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Disambiguation Modal (Duplicate Business Names Edge Case) -->
    <div x-show="showDisambiguationModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl border border-slate-200" @click.outside="showDisambiguationModal = false">
            <div class="flex items-center gap-2.5 text-indigo-700 font-bold mb-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center">
                    <i data-lucide="git-branch" class="w-4 h-4 text-indigo-600"></i>
                </div>
                <span>Business Disambiguation</span>
            </div>
            <h3 class="font-bold text-base text-slate-900 mb-1">Multiple Locations / Branches Found</h3>
            <p class="text-xs text-slate-500 mb-6">
                We detected multiple listings matching your business name. Select the exact branch or location to use.
            </p>

            <div class="space-y-3 mb-6">
                @foreach($website->business->disambiguationCandidates as $cand)
                    <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between">
                        <div>
                            <div class="font-bold text-xs text-slate-900">{{ $cand->name }} - {{ $cand->city }}</div>
                            <div class="text-[11px] text-slate-500">{{ $cand->address ?: 'Central Location' }}</div>
                            @if($cand->phone)
                                <div class="text-[10px] text-slate-400 font-mono">{{ $cand->phone }}</div>
                            @endif
                        </div>
                        <button type="button" @click="selectDisambiguationCandidate({{ $cand->id }})"
                                class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold">
                            Confirm Location
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end">
                <button type="button" @click="showDisambiguationModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function websiteEditor() {
        return {
            activeTab: 'sections',
            viewport: 'desktop',
            isPublished: {{ $website->is_published ? 'true' : 'false' }},
            publicUrl: '{{ route('public.site', $website->slug) }}',
            showRegenerateModal: false,
            showConflictModal: false,
            showDisambiguationModal: false,
            activeRegenId: null,
            activeRegenType: '',
            regenInstruction: '',
            isRegenerating: false,
            themeConfig: {
                theme: '{{ $website->theme }}',
                primary_color: '{{ $website->theme_config['primary_color'] ?? '#2563eb' }}',
                secondary_color: '{{ $website->theme_config['secondary_color'] ?? '#0ea5e9' }}',
                font_family: "{{ $website->theme_config['font_family'] ?? 'Inter, sans-serif' }}",
            },
            get viewportStyles() {
                if (this.viewport === 'mobile') {
                    return 'width: 380px; max-width: 100%; height: 95%;';
                }
                if (this.viewport === 'tablet') {
                    return 'width: 768px; max-width: 100%; height: 95%;';
                }
                return 'width: 100%; height: 100%;';
            },
            reloadIframe() {
                const iframe = this.$refs.siteIframe;
                if (iframe) {
                    iframe.src = iframe.src.split('#')[0] + '&t=' + new Date().getTime();
                }
            },
            saveSection(id) {
                const title = document.getElementById('title_' + id)?.value;
                const subtitle = document.getElementById('subtitle_' + id)?.value;

                fetch('/builder/section/' + id + '/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        title: title,
                        subtitle: subtitle,
                        content: {} // kept existing via backend handler
                    })
                })
                .then(r => r.json())
                .then(data => {
                    this.reloadIframe();
                    alert('Section updated!');
                });
            },
            toggleVisibility(id) {
                fetch('/builder/section/' + id + '/toggle', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(() => {
                    this.reloadIframe();
                });
            },
            openRegenerateModal(id, type, title) {
                this.activeRegenId = id;
                this.activeRegenType = type;
                this.regenInstruction = '';
                this.showRegenerateModal = true;
            },
            submitSectionRegenerate() {
                if (!this.regenInstruction.trim()) {
                    alert('Please provide instructions for the AI.');
                    return;
                }
                this.isRegenerating = true;

                fetch('/builder/section/' + this.activeRegenId + '/regenerate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        instruction: this.regenInstruction
                    })
                })
                .then(r => r.json())
                .then(data => {
                    this.isRegenerating = false;
                    this.showRegenerateModal = false;
                    this.reloadIframe();
                    alert(data.message || 'Section regenerated successfully!');
                    location.reload();
                })
                .catch(() => {
                    this.isRegenerating = false;
                    alert('Could not regenerate section.');
                });
            },
            saveTheme() {
                fetch('/builder/{{ $website->id }}/theme', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(this.themeConfig)
                })
                .then(r => r.json())
                .then(() => {
                    this.reloadIframe();
                });
            },
            publishWebsite() {
                fetch('/builder/{{ $website->id }}/publish', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    this.isPublished = true;
                    alert('Your website is now LIVE at ' + data.published_url);
                });
            },
            unpublishWebsite() {
                fetch('/builder/{{ $website->id }}/unpublish', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(() => {
                    this.isPublished = false;
                    alert('Website unpublished. Set to Draft.');
                });
            },
            resolveConflict(conflictId, chosenValue) {
                fetch('/builder/business/{{ $website->business_id }}/resolve-conflict', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        conflict_id: conflictId,
                        chosen_value: chosenValue
                    })
                })
                .then(r => r.json())
                .then(data => {
                    alert('Conflict resolved with: ' + chosenValue);
                    location.reload();
                });
            },
            selectDisambiguationCandidate(candidateId) {
                fetch('/builder/business/{{ $website->business_id }}/select-disambiguation', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        candidate_id: candidateId
                    })
                })
                .then(r => r.json())
                .then(data => {
                    alert('Location confirmed!');
                    location.reload();
                });
            }
        };
    }
</script>
@endpush
@endsection
