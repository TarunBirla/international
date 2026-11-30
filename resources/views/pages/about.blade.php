@extends('layouts.app')

@section('title', 'About Us — UK\'s Largest B2B Wholesale Marketplace & Sourcing Network')

@section('meta_description', 'Learn about Mart, the UK\'s leading B2B marketplace connecting over 2.5 million wholesale buyers directly with 150,000+ verified manufacturers and exporters worldwide.')

@section('content')

<!-- ==========================================
     HERO BANNER WITH HIGH-RES IMAGE & BRAND BADGE
========================================== -->
<section class="relative bg-gradient-to-br from-[#121d5a] via-brand-900 to-slate-900 text-white py-16 sm:py-24 overflow-hidden border-b border-slate-800">
    
    <!-- Background Ambient Glow & Geometric Arcs -->
    <div class="absolute inset-0 pointer-events-none opacity-20">
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-brand-400 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-amber-400 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/3 w-[600px] h-[600px] rounded-full border border-white/10 -translate-y-1/2"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl space-y-4 sm:space-y-6">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs text-slate-300 font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-500"></i>
                <span class="text-amber-400">About Us</span>
            </nav>

            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full text-xs font-bold bg-white/10 backdrop-blur-md text-amber-300 border border-white/15">
                <i class="fa-solid fa-award text-amber-400"></i>
                <span>UK's Premier B2B Sourcing Platform</span>
            </div>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                Empowering Global Wholesale <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-400 to-amber-300">Trade & Manufacturing</span>
            </h1>

            <p class="text-sm sm:text-lg text-slate-300 leading-relaxed font-normal max-w-2xl">
                Mart connects over 2.5 Million wholesale buyers directly with 150,000+ verified factories and industrial suppliers across the United Kingdom, India, China, and Europe.
            </p>

            <div class="pt-2 flex flex-wrap items-center gap-3">
                <a href="{{ route('products.index') }}" class="px-5 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-extrabold text-xs sm:text-sm shadow-lg shadow-orange-500/25 transition transform hover:scale-105">
                    <i class="fa-solid fa-boxes-stacked mr-1.5"></i> Explore Catalog
                </a>
                <a href="{{ route('register', ['role' => 'supplier']) }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-extrabold text-xs sm:text-sm backdrop-blur-md transition border border-white/20">
                    <i class="fa-solid fa-store mr-1.5"></i> Register as Supplier
                </a>
            </div>

        </div>
    </div>
</section>

<!-- ==========================================
     SECTION 1: WHO WE ARE (Two-Column Story & High-Impact Image)
========================================== -->
<section class="py-16 sm:py-24 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <!-- Left 6 Cols: Story & Content -->
            <div class="lg:col-span-6 space-y-6">
                
                <div class="space-y-2">
                    <span class="text-xs font-bold text-brand-700 uppercase tracking-wider block">Our Story & Identity</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Bridging the Gap Between Factories and Wholesale Buyers
                    </h2>
                </div>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Founded with the vision to eliminate traditional supply-chain inefficiencies, <strong>Mart</strong> operates as a technology-first B2B marketplace. Traditional international trade was burdened by layers of intermediaries, inflated commissions, opaque pricing, and complex customs barriers.
                </p>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Inspired by the transparent direct-sourcing model of IndiaMART, we built an end-to-end ecosystem where buyers can post custom requirements (RFQs), receive direct competitive factory quotes within 24 hours, negotiate terms, calculate UK import duties, and track production orders safely.
                </p>

                <!-- Key Highlights Checklist -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    <div class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base mt-0.5"></i>
                        <div>
                            <strong class="text-xs text-slate-900 block font-bold">100% Factory Direct</strong>
                            <span class="text-[11px] text-slate-500">Zero broker commissions or markups.</span>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base mt-0.5"></i>
                        <div>
                            <strong class="text-xs text-slate-900 block font-bold">Verified Audit Reports</strong>
                            <span class="text-[11px] text-slate-500">ISO, CE & RoHS certified makers.</span>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base mt-0.5"></i>
                        <div>
                            <strong class="text-xs text-slate-900 block font-bold">Fast Quotes in 24h</strong>
                            <span class="text-[11px] text-slate-500">Receive multiple bids promptly.</span>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base mt-0.5"></i>
                        <div>
                            <strong class="text-xs text-slate-900 block font-bold">Full Customs Support</strong>
                            <span class="text-[11px] text-slate-500">Integrated HMRC CDS declarations.</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right 6 Cols: Visual Showcase Image with Floating Badges -->
            <div class="lg:col-span-6 relative">
                
                <!-- Main Image Card -->
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200 aspect-[4/3] bg-slate-100 group">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1200&auto=format&fit=crop&q=80" 
                         alt="Advanced Precision Manufacturing & Quality Control" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700" 
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                    
                    <div class="absolute bottom-4 left-5 right-5 text-white">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400 block mb-1">State-of-the-Art Production</span>
                        <p class="text-xs sm:text-sm font-bold text-slate-100 leading-snug">
                            Over 150,000 certified production lines supplying heavy industrial equipment, robotics, raw materials and consumer goods.
                        </p>
                    </div>
                </div>

                <!-- Floating Badge 1 (Top Right) -->
                <div class="absolute -top-4 -right-4 sm:-top-6 sm:-right-6 bg-white p-3.5 sm:p-4 rounded-2xl shadow-xl border border-slate-200 flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg font-black">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <span class="text-xs font-black text-slate-900 block">Trade Assurance</span>
                        <span class="text-[10px] text-slate-500 font-semibold">100% Escrow Protection</span>
                    </div>
                </div>

                <!-- Floating Badge 2 (Bottom Left) -->
                <div class="absolute -bottom-5 -left-4 sm:-bottom-6 sm:-left-6 bg-white p-3.5 sm:p-4 rounded-2xl shadow-xl border border-slate-200 flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg font-black">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <div>
                        <span class="text-xs font-black text-slate-900 block">25+ Years Experience</span>
                        <span class="text-[10px] text-slate-500 font-semibold">Empowering Global B2B</span>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- ==========================================
     SECTION 2: MISSION & VISION CARDS
========================================== -->
<section class="py-16 sm:py-20 bg-slate-50/70 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
            <span class="text-xs font-bold text-brand-700 uppercase tracking-wider block">Our Core Purpose</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Mission & Vision
            </h2>
            <p class="text-slate-500 text-xs sm:text-sm">
                Driving innovation, fair pricing, and trust across global wholesale supply chains.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Mission Card -->
            <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-md relative overflow-hidden group hover:border-brand-500 transition">
                <div class="h-2 w-full bg-gradient-to-r from-brand-600 to-blue-500 absolute top-0 left-0"></div>
                
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-700 text-2xl flex items-center justify-center mb-6 shadow-xs">
                    <i class="fa-solid fa-bullseye"></i>
                </div>

                <h3 class="text-xl sm:text-2xl font-black text-slate-900 mb-3">Our Mission</h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                    To make B2B procurement effortless, fast, and transparent. We empower retailers, distributors, wholesalers, and construction firms to discover, verify, and source directly from manufacturers at genuine factory prices without hidden costs.
                </p>

                <ul class="space-y-2 text-xs text-slate-700 font-medium">
                    <li class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-brand-600"></i>
                        <span>Democratize wholesale manufacturing access for every enterprise</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-brand-600"></i>
                        <span>Provide instant quotes and real-time supplier comparison tools</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-brand-600"></i>
                        <span>Simplify cross-border logistics and customs documentation</span>
                    </li>
                </ul>
            </div>

            <!-- Vision Card -->
            <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-md relative overflow-hidden group hover:border-amber-500 transition">
                <div class="h-2 w-full bg-gradient-to-r from-amber-500 to-orange-500 absolute top-0 left-0"></div>
                
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 text-2xl flex items-center justify-center mb-6 shadow-xs">
                    <i class="fa-solid fa-eye"></i>
                </div>

                <h3 class="text-xl sm:text-2xl font-black text-slate-900 mb-3">Our Vision</h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">
                    To become the world's most trusted and technologically advanced B2B trade corridor connecting European & British wholesale demand with international industrial powerhouses in India, China, and beyond.
                </p>

                <ul class="space-y-2 text-xs text-slate-700 font-medium">
                    <li class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-amber-600"></i>
                        <span>Zero fraud risk with rigorous multi-tier seller vetting</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-amber-600"></i>
                        <span>Digital landed cost transparency with UK duty & VAT calculators</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-amber-600"></i>
                        <span>End-to-end shipment visibility from factory floor to warehouse door</span>
                    </li>
                </ul>
            </div>

        </div>

    </div>
</section>

<!-- ==========================================
     SECTION 3: BY THE NUMBERS (Platform Scale & Impact)
========================================== -->
<section class="py-16 sm:py-20 bg-gradient-to-r from-slate-900 via-brand-950 to-slate-900 text-white relative overflow-hidden">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-2xl mx-auto mb-14 space-y-2">
            <span class="text-xs font-bold text-amber-400 uppercase tracking-wider block">Scale & Reliability</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                Our Global Scale by the Numbers
            </h2>
            <p class="text-slate-400 text-xs sm:text-sm">
                A high-volume trading infrastructure powering millions of business transactions annually.
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
            
            <div class="p-6 rounded-2xl bg-white/5 border border-white/10 text-center space-y-2 backdrop-blur-md">
                <span class="text-3xl sm:text-5xl font-black text-amber-400 block tracking-tight">2.5M+</span>
                <strong class="text-xs sm:text-sm font-bold text-white block">Active Wholesale Buyers</strong>
                <p class="text-[11px] text-slate-400">Regularly posting RFQs and procuring inventory.</p>
            </div>

            <div class="p-6 rounded-2xl bg-white/5 border border-white/10 text-center space-y-2 backdrop-blur-md">
                <span class="text-3xl sm:text-5xl font-black text-emerald-400 block tracking-tight">150,000+</span>
                <strong class="text-xs sm:text-sm font-bold text-white block">Verified Manufacturers</strong>
                <p class="text-[11px] text-slate-400">Inspected factories across India, China & Europe.</p>
            </div>

            <div class="p-6 rounded-2xl bg-white/5 border border-white/10 text-center space-y-2 backdrop-blur-md">
                <span class="text-3xl sm:text-5xl font-black text-sky-400 block tracking-tight">12M+</span>
                <strong class="text-xs sm:text-sm font-bold text-white block">Listed Products & Parts</strong>
                <p class="text-[11px] text-slate-400">Machinery, raw materials, electronics & apparel.</p>
            </div>

            <div class="p-6 rounded-2xl bg-white/5 border border-white/10 text-center space-y-2 backdrop-blur-md">
                <span class="text-3xl sm:text-5xl font-black text-purple-400 block tracking-tight">80+</span>
                <strong class="text-xs sm:text-sm font-bold text-white block">Trade Corridors & Hubs</strong>
                <p class="text-[11px] text-slate-400">Direct logistics corridors with sea and air freight.</p>
            </div>

        </div>
    </div>
</section>

<!-- ==========================================
     SECTION 4: HOW WE VERIFY SUPPLIERS (Trust & Safety Process)
========================================== -->
<section class="py-16 sm:py-24 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-14 space-y-2">
            <span class="text-xs font-bold text-brand-700 uppercase tracking-wider block">Security & Integrity</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Our 4-Step Verification Process
            </h2>
            <p class="text-slate-500 text-xs sm:text-sm">
                How we protect buyers and maintain high-grade manufacturing standards on Mart.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Step 1 -->
            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/90 relative space-y-3">
                <div class="w-10 h-10 rounded-xl bg-brand-700 text-white font-black text-sm flex items-center justify-center">
                    01
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Legal Business KYC</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Official incorporation check, tax identification (VAT/GST/EIN), and cross-checking corporate directors against legal records.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/90 relative space-y-3">
                <div class="w-10 h-10 rounded-xl bg-brand-700 text-white font-black text-sm flex items-center justify-center">
                    02
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Factory Audit & Standards</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Verification of manufacturing plant machinery, assembly line capacity, ISO 9001, CE, and international quality management certifications.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/90 relative space-y-3">
                <div class="w-10 h-10 rounded-xl bg-brand-700 text-white font-black text-sm flex items-center justify-center">
                    03
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Sample QA & Testing</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Sellers must support sample orders, pre-shipment quality inspection reports (SGS/Bureau Veritas), and material grade documentation.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/90 relative space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-black text-sm flex items-center justify-center">
                    04
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Trade Escrow Protection</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Buyer funds are held in secure escrow until the Bill of Lading (B/L) is confirmed and customs clearance documents are certified.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- ==========================================
     SECTION 5: GLOBAL LOGISTICS & SOURCING HUBS (Photos & Details)
========================================== -->
<section class="py-16 sm:py-24 bg-slate-50/70 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-12 gap-3">
            <div>
                <span class="text-xs font-bold text-brand-700 uppercase tracking-wider block">Worldwide Infrastructure</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Our Global Hubs & Offices
                </h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-1">
                    Operating physical presence across the world's most critical industrial export corridors.
                </p>
            </div>
            <a href="{{ route('contact') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center">
                <span>Contact Local Offices</span>
                <i class="fa-solid fa-arrow-right ml-1.5"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Hub 1: London, UK -->
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition group flex flex-col justify-between">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&auto=format&fit=crop&q=80" 
                             alt="London Corporate Headquarters" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" 
                             loading="lazy">
                        <div class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/95 text-slate-900 shadow">
                            🇬🇧 Global HQ
                        </div>
                    </div>

                    <div class="p-5 space-y-2">
                        <h3 class="font-bold text-base text-slate-900">London, United Kingdom</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            <strong>Canary Wharf Financial Centre</strong><br>
                            Executive management, banking escrow operations, and European buyer relations.
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-0 text-[11px] text-brand-700 font-bold">
                    <i class="fa-solid fa-envelope mr-1 text-slate-400"></i> london@international.nexteck.uk
                </div>
            </div>

            <!-- Hub 2: Felixstowe Port, UK -->
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition group flex flex-col justify-between">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=800&auto=format&fit=crop&q=80" 
                             alt="Felixstowe Port Customs Depot" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" 
                             loading="lazy">
                        <div class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/95 text-slate-900 shadow">
                            🇬🇧 Port Customs
                        </div>
                    </div>

                    <div class="p-5 space-y-2">
                        <h3 class="font-bold text-base text-slate-900">Felixstowe Port, UK</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            <strong>Dock Head House Operations</strong><br>
                            HMRC CDS digital customs declaration processing, port clearance & bonded warehousing.
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-0 text-[11px] text-brand-700 font-bold">
                    <i class="fa-solid fa-ship mr-1 text-slate-400"></i> customs@international.nexteck.uk
                </div>
            </div>

            <!-- Hub 3: Pune, India -->
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition group flex flex-col justify-between">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1504917599217-d4dc5ebe6122?w=800&auto=format&fit=crop&q=80" 
                             alt="Pune Industrial Manufacturing Cluster" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" 
                             loading="lazy">
                        <div class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/95 text-slate-900 shadow">
                            🇮🇳 Sourcing Hub
                        </div>
                    </div>

                    <div class="p-5 space-y-2">
                        <h3 class="font-bold text-base text-slate-900">Pune / Mumbai, India</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            <strong>MIDC Industrial Complex</strong><br>
                            Heavy engineering, auto components, steel forgings, textile & chemical factory audits.
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-0 text-[11px] text-brand-700 font-bold">
                    <i class="fa-solid fa-industry mr-1 text-slate-400"></i> india@international.nexteck.uk
                </div>
            </div>

            <!-- Hub 4: Shanghai, China -->
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition group flex flex-col justify-between">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1538688525198-9b88f6f53126?w=800&auto=format&fit=crop&q=80" 
                             alt="Shanghai Export Logistics Port" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" 
                             loading="lazy">
                        <div class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/95 text-slate-900 shadow">
                            🇨🇳 Export Hub
                        </div>
                    </div>

                    <div class="p-5 space-y-2">
                        <h3 class="font-bold text-base text-slate-900">Shanghai / Ningbo, China</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            <strong>Pudong Free Trade Zone</strong><br>
                            CNC machines, consumer electronics, solar photovoltaics & container freight staging.
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-0 text-[11px] text-brand-700 font-bold">
                    <i class="fa-solid fa-box mr-1 text-slate-400"></i> asia@international.nexteck.uk
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ==========================================
     SECTION 6: CTA BANNER (Join Mart Network)
========================================== -->
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-gradient-to-r from-brand-900 via-blue-900 to-slate-900 rounded-3xl p-8 sm:p-14 text-white shadow-2xl relative overflow-hidden">
            
            <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>
            
            <div class="relative z-10 max-w-2xl space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-300 block">Start Trading Today</span>
                <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
                    Join Over 2.5 Million Wholesale Businesses on Mart
                </h2>
                <p class="text-slate-300 text-xs sm:text-base leading-relaxed">
                    Whether you are an established importer looking for verified factory quotations or a certified manufacturer seeking global buyers, Mart is your trusted partner.
                </p>

                <div class="pt-4 flex flex-wrap items-center gap-3">
                    <a href="{{ route('home') }}" class="px-6 py-3.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-black text-xs sm:text-sm shadow-lg shadow-orange-500/30 transition transform hover:scale-105">
                        <i class="fa-solid fa-file-pen mr-2"></i> Go to Homepage
                    </a>
                    <a href="{{ route('register', ['role' => 'supplier']) }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm backdrop-blur-md transition border border-white/20">
                        <i class="fa-solid fa-store mr-2"></i> Register as Supplier
                    </a>
                    <a href="{{ route('contact') }}" class="px-6 py-3.5 rounded-xl bg-transparent hover:bg-white/10 text-slate-300 hover:text-white font-bold text-xs sm:text-sm transition">
                        Contact Sales &rarr;
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
