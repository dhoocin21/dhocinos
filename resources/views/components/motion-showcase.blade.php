@props(['cars' => null])

@php
    $motionScenes = \App\Models\Setting::getJson('motion_reel_scenes', null);
    if (empty($motionScenes)) {
        $motionScenes = [
            [
                'badge' => 'PROBLEM SOLVED #1',
                'title' => 'Brosur Kertas & Chat Tercecer?',
                'description' => 'Sales konvensional kehilangan hingga 68% calon pembeli karena informasi lambat, katalog PDF yang berat, dan tidak ada sistem tracking pengunjung otomatis.',
                'icon' => 'document',
                'color' => 'rose',
            ],
            [
                'badge' => 'INNOVATION #2',
                'title' => 'Showroom Virtual 24 Jam Siaga',
                'description' => 'Katalog 3D interaktif, simulasi kredit instan, dan visualisasi eksterior 360° yang bisa diakses calon pelanggan dari mana saja kapan saja.',
                'icon' => 'showroom',
                'color' => 'cyan',
            ],
            [
                'badge' => 'CONVERSION SPEED #3',
                'title' => 'Booking Test Drive Masuk 3 Detik',
                'description' => 'Data calon customer dan minat unit terformat rapi dan langsung dikirim ke WhatsApp sales consultant tanpa perlu isi form panjang yang melelahkan.',
                'icon' => 'whatsapp',
                'color' => 'emerald',
            ],
            [
                'badge' => 'INTELLIGENCE #4',
                'title' => 'Dashboard Analitik Real-Time',
                'description' => 'Pantau traffic asal iklan (Google Ads, Meta Pixel, TikTok), mobil paling banyak dilihat, hingga heatmaps durasi kunjungan secara transparan.',
                'icon' => 'analytics',
                'color' => 'indigo',
            ],
            [
                'badge' => 'GET STARTED TODAY',
                'title' => 'Siap Tingkatkan Penjualan Anda?',
                'description' => 'Upgrade strategi digital marketing Anda sekarang bersama platform showroom masa depan.',
                'icon' => 'cta',
                'color' => 'amber',
            ],
        ];
    }
    $sceneDuration = (int) \App\Models\Setting::get('motion_reel_duration_per_scene', 6);
@endphp

<section id="motion-showcase" 
         x-data="motionLab()" 
         x-init="init()"
         class="relative py-16 md:py-24 bg-[#050914] text-white overflow-hidden border-t border-b border-cyan-500/20 select-none">

    <!-- Ambient Glow & Cyber Grid Background -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <canvas id="motionCanvas" class="absolute inset-0 w-full h-full opacity-60"></canvas>
        <div class="absolute inset-0 bg-gradient-to-b from-[#050914] via-transparent to-[#050914]"></div>
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[350px] rounded-full blur-[140px] opacity-25 transition-all duration-700 pointer-events-none"
             :class="{
                'bg-cyan-500': driveMode === 'eco',
                'bg-amber-500': driveMode === 'sport',
                'bg-rose-600': driveMode === 'n_mode'
             }"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-cyan-400/30 backdrop-blur-md mb-4 shadow-[0_0_20px_rgba(6,182,212,0.25)]">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                <span class="text-[11px] font-black uppercase tracking-[0.25em] text-cyan-300">AutoShow Motion Lab 60 FPS</span>
            </div>
            <h2 class="text-3xl sm:text-5xl md:text-6xl font-black tracking-tight text-white mb-4">
                CINEMATIC <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-sky-300 to-indigo-400">TELEMETRY</span> HUD
            </h2>
            <p class="text-slate-400 text-xs sm:text-sm md:text-base font-light max-w-2xl mx-auto">
                Eksplorasi grafis gerak interaktif, performa akselerasi instan, dan visualisasi sistem sensor cerdas Hyundai secara real-time.
            </p>
        </div>

        <!-- Mode & Audio Control Toolbar -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 bg-slate-900/80 border border-slate-800 p-3 sm:p-4 rounded-2xl backdrop-blur-xl">
            <!-- Drive Mode Switcher -->
            <div class="flex items-center gap-1.5 sm:gap-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mr-2 hidden sm:inline">Drive Mode:</span>
                
                <button @click="setDriveMode('eco')" 
                        type="button"
                        :class="driveMode === 'eco' ? 'bg-cyan-500 text-slate-950 font-black shadow-[0_0_15px_rgba(6,182,212,0.5)]' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-700'"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all flex items-center gap-1.5 border border-cyan-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-300"></span>
                    <span>Eco Cruise</span>
                </button>

                <button @click="setDriveMode('sport')" 
                        type="button"
                        :class="driveMode === 'sport' ? 'bg-amber-500 text-slate-950 font-black shadow-[0_0_15px_rgba(245,158,11,0.5)]' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-700'"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all flex items-center gap-1.5 border border-amber-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                    <span>Sport Dynamics</span>
                </button>

                <button @click="setDriveMode('n_mode')" 
                        type="button"
                        :class="driveMode === 'n_mode' ? 'bg-rose-600 text-white font-black shadow-[0_0_20px_rgba(225,29,72,0.6)] animate-pulse' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-700'"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all flex items-center gap-1.5 border border-rose-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                    <span>Hyper N-Mode</span>
                </button>
            </div>

            <!-- Action Tools: Audio Toggle & Video Motion Reel Launch -->
            <div class="flex items-center gap-3">
                <!-- Sound Toggle Button -->
                <button @click="toggleSound()" 
                        type="button"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-slate-800/80 hover:bg-slate-700 border border-slate-700 text-slate-300 flex items-center gap-2 transition-all">
                    <template x-if="soundEnabled">
                        <span class="flex items-center gap-1.5 text-cyan-400">
                            <svg class="w-3.5 h-3.5 animate-pulse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 5 6 9H2v6h4l5 4V5Z"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>
                            <span>Audio On</span>
                        </span>
                    </template>
                    <template x-if="!soundEnabled">
                        <span class="flex items-center gap-1.5 text-slate-400">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 5 6 9H2v6h4l5 4V5Z"/><line x1="23" x2="1" y1="9" y2="15"/></svg>
                            <span>Muted</span>
                        </span>
                    </template>
                </button>

                <!-- 60s Motion Graphic Reel Launcher -->
                <button @click="openReelModal = true; startReel()" 
                        type="button"
                        class="px-4 py-1.5 rounded-xl text-xs font-black uppercase tracking-wider bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white shadow-lg shadow-cyan-500/30 flex items-center gap-2 hover:scale-105 transition-all">
                    <svg class="w-3.5 h-3.5 text-amber-300" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                    <span>Tonton Motion Reel (60s)</span>
                </button>
            </div>
        </div>

        <!-- MAIN INTERACTIVE COCKPIT STAGE -->
        <div class="relative bg-gradient-to-b from-slate-900/90 via-[#070e1e]/90 to-black/95 border border-cyan-500/30 rounded-3xl p-6 sm:p-8 md:p-10 shadow-2xl overflow-hidden backdrop-blur-2xl">
            
            <!-- Tech Grid Overlay -->
            <div class="absolute inset-0 bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:24px_24px] opacity-10 pointer-events-none"></div>

            <!-- Top Cockpit Status Bar -->
            <div class="flex flex-wrap items-center justify-between border-b border-white/10 pb-4 mb-8 text-[11px] font-mono tracking-wider text-slate-400">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span class="text-emerald-400 font-bold">SYSTEM ACTIVE</span>
                    </div>
                    <div class="hidden sm:block">FRAME RATE: <span class="text-cyan-400 font-bold">60.0 FPS</span></div>
                    <div class="hidden md:block">CHASSIS: <span class="text-white font-bold" x-text="currentCar.platform"></span></div>
                </div>
                <div class="flex items-center gap-3">
                    <span>TELEMETRY SYNC:</span>
                    <span class="px-2 py-0.5 rounded bg-cyan-950 text-cyan-300 border border-cyan-800 font-bold" x-text="driveMode.toUpperCase()"></span>
                </div>
            </div>

            <!-- 3-Column Cockpit Layout: Gauges (Left), Hologram Car (Center), ADAS Radar (Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- LEFT COLUMN: SPEEDOMETER & TACHOMETER (4 cols) -->
                <div class="lg:col-span-3 flex flex-col items-center lg:items-start justify-center gap-6 order-2 lg:order-1">
                    
                    <!-- Circular HUD Speedometer Gauge (Clean 260° Automotive Cluster) -->
                    <div class="relative w-56 h-56 sm:w-64 sm:h-64 flex items-center justify-center">
                        <svg class="w-full h-full" viewBox="0 0 200 200">
                            <!-- Background Track Arc -->
                            <path d="M 42.5 148.2 A 75 75 0 1 1 157.5 148.2" 
                                  fill="none" 
                                  stroke="#1e293b" 
                                  stroke-width="12" 
                                  stroke-linecap="round"/>
                            
                            <!-- Glowing Active Speed Arc with pathLength="100" for exact % filling -->
                            <path d="M 42.5 148.2 A 75 75 0 1 1 157.5 148.2" 
                                  fill="none" 
                                  :stroke="modeColor" 
                                  stroke-width="12" 
                                  stroke-linecap="round" 
                                  pathLength="100" 
                                  stroke-dasharray="100" 
                                  :stroke-dashoffset="100 - Math.min(100, Math.max(0, (currentSpeed / topMaxSpeed) * 100))"
                                  class="transition-all duration-75 filter drop-shadow-[0_0_12px_rgba(6,182,212,0.9)]"/>

                            <!-- Zero & Max Speed Labels on Gauge -->
                            <text x="36" y="168" fill="#64748b" font-size="10" font-family="monospace" font-weight="bold" text-anchor="middle">0</text>
                            <text x="164" y="168" fill="#64748b" font-size="10" font-family="monospace" font-weight="bold" text-anchor="middle" x-text="topMaxSpeed"></text>
                        </svg>

                        <!-- Center Digital Readout -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center pt-2">
                            <span class="text-[10px] font-mono tracking-widest text-slate-400 uppercase font-semibold">SPEED</span>
                            <span class="text-4xl sm:text-5xl font-black font-mono tracking-tight text-white transition-all duration-75" 
                                  :class="isAccelerating ? 'scale-110 text-cyan-200' : ''"
                                  x-text="Math.round(currentSpeed)"></span>
                            <span class="text-[11px] font-bold tracking-widest transition-colors duration-300"
                                  :style="'color: ' + modeColor">KM / H</span>
                        </div>
                    </div>

                    <!-- Throttle & Acceleration Trigger -->
                    <div class="w-full flex flex-col gap-2 relative z-20">
                        <button @pointerdown.prevent="startAccelerating()" 
                                @pointerup.prevent="stopAccelerating()" 
                                @pointerleave.prevent="stopAccelerating()"
                                @pointercancel.prevent="stopAccelerating()"
                                @contextmenu.prevent
                                type="button"
                                class="w-full py-4 px-6 rounded-2xl font-black text-xs uppercase tracking-widest transition-all flex items-center justify-center gap-3 select-none active:scale-95 shadow-xl cursor-pointer"
                                :class="driveMode === 'n_mode' ? 'bg-gradient-to-r from-rose-600 to-red-500 hover:from-rose-500 hover:to-red-400 text-white shadow-rose-600/30' : (driveMode === 'sport' ? 'bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-slate-950 shadow-amber-500/30' : 'bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white shadow-cyan-500/30')">
                            <svg class="w-4 h-4" :class="isAccelerating ? 'animate-spin' : 'animate-bounce'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
                            <span x-text="isAccelerating ? 'AKSELERASI SEDANG AKTIF...' : 'TEKAN & TAHAN PEDAL GAS'"></span>
                        </button>
                        <span class="text-[10px] text-center text-slate-400 font-mono">Tahan tombol untuk simulasi akselerasi 0-100 km/h</span>
                    </div>

                    <!-- Acceleration Record Pill & Live 0-100 Stopwatch -->
                    <div class="w-full bg-white/5 border border-white/10 rounded-2xl p-3.5 flex flex-col gap-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-400 font-medium">Spek Resmi 0-100:</span>
                            <span class="font-mono font-bold text-amber-400 text-sm" x-text="currentCar.zeroToHundred + ' detik'"></span>
                        </div>
                        <div class="border-t border-white/5 pt-2 flex items-center justify-between">
                            <span class="text-[11px] text-slate-400 font-mono flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full" :class="isAccelerating ? 'bg-rose-500 animate-ping' : (achievedTime ? 'bg-emerald-400' : 'bg-slate-600')"></span>
                                <span>Stopwatch 0-100:</span>
                            </span>
                            <span class="font-mono font-black text-sm" 
                                  :class="achievedTime ? 'text-emerald-400 animate-pulse' : (isAccelerating ? 'text-cyan-300' : 'text-slate-500')" 
                                  x-text="displayTimer">
                            </span>
                        </div>
                        <template x-if="achievedTime">
                            <div class="text-[10px] text-emerald-400 font-mono text-center bg-emerald-950/60 border border-emerald-500/30 rounded-lg py-1 px-2 font-bold animate-pulse">
                                ✅ TEPAT SESUAI SPESIFIKASI HYUNDAI.COM!
                            </div>
                        </template>
                    </div>
                </div>

                <!-- CENTER COLUMN: CAR HOLOGRAM WITH LASER SCAN (6 cols) -->
                <div class="lg:col-span-6 flex flex-col items-center justify-center order-1 lg:order-2">
                    
                    <!-- Car Category & Name Badge -->
                    <div class="text-center mb-4">
                        <span class="text-[11px] font-black uppercase tracking-[0.3em] px-3 py-1 rounded-full bg-cyan-950/70 border border-cyan-800 text-cyan-300" x-text="currentCar.category"></span>
                        <h3 class="text-2xl sm:text-4xl font-black text-white tracking-wide mt-2" x-text="currentCar.name"></h3>
                        <p class="text-xs sm:text-sm text-slate-400 font-mono mt-1" x-text="currentCar.subtitle"></p>
                    </div>

                    <!-- Car Holographic Stage Viewport -->
                    <div class="relative w-full h-[240px] sm:h-[300px] md:h-[340px] flex items-center justify-center group">
                        
                        <!-- Stage Lighting & Platform Disk -->
                        <div class="absolute bottom-2 w-3/4 h-16 bg-cyan-500/20 rounded-[100%] blur-xl pointer-events-none transition-all duration-500"
                             :class="{
                                'bg-cyan-500/30 scale-100': driveMode === 'eco',
                                'bg-amber-500/30 scale-110': driveMode === 'sport',
                                'bg-rose-600/40 scale-125': driveMode === 'n_mode'
                             }"></div>
                        <div class="absolute bottom-4 w-4/5 h-8 border border-cyan-500/30 rounded-[100%] pointer-events-none"></div>

                        <!-- Car Transparent Silhouette with Parallax Floating -->
                        <div class="relative z-10 w-full h-full flex items-center justify-center transition-transform duration-500 hover:scale-105">
                            <img :src="currentCar.image" 
                                 :alt="currentCar.name" 
                                 class="max-w-[90%] sm:max-w-[85%] max-h-[85%] object-contain drop-shadow-[0_25px_35px_rgba(0,0,0,0.8)] filter transition-all duration-300">
                            
                            <!-- Laser Scanning Wireframe Line -->
                            <div class="laser-scanner pointer-events-none"></div>
                        </div>

                        <!-- HUD Floating Data Targets (Pins) -->
                        <div class="absolute top-6 left-4 sm:left-8 bg-slate-900/90 border border-cyan-500/40 rounded-lg px-2.5 py-1 backdrop-blur-md hidden sm:flex items-center gap-1.5 shadow-lg">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span>
                            <span class="text-[10px] font-mono text-cyan-300 font-bold" x-text="'POWER: ' + currentCar.power"></span>
                        </div>

                        <div class="absolute bottom-10 right-4 sm:right-8 bg-slate-900/90 border border-amber-500/40 rounded-lg px-2.5 py-1 backdrop-blur-md hidden sm:flex items-center gap-1.5 shadow-lg">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                            <span class="text-[10px] font-mono text-amber-300 font-bold" x-text="'TORQUE: ' + currentCar.torque"></span>
                        </div>
                    </div>

                    <!-- Car Category Filter Tabs & Selector -->
                    <div class="w-full mt-4 flex flex-col items-center gap-2.5">
                        <!-- Category Filter Pills -->
                        <div class="flex flex-wrap items-center justify-center gap-1 sm:gap-1.5">
                            <template x-for="cat in ['ALL', 'EV', 'HEV', 'SUV', 'MPV']" :key="cat">
                                <button @click="categoryFilter = cat" 
                                        type="button"
                                        :class="categoryFilter === cat ? 'bg-cyan-500 text-slate-950 font-black shadow-md border-cyan-400' : 'bg-slate-800/60 text-slate-400 hover:text-white border-slate-700'"
                                        class="px-2.5 py-1 rounded-lg text-[10px] font-mono uppercase tracking-wider border transition-all cursor-pointer">
                                    <span x-text="cat === 'ALL' ? 'Semua Model' : (cat === 'EV' ? '⚡ Listrik (EV)' : (cat === 'HEV' ? '🌿 Hybrid (HEV)' : (cat === 'SUV' ? '🚙 SUV' : '🚐 MPV')))"></span>
                                </button>
                            </template>
                        </div>

                        <!-- Filtered Car Buttons -->
                        <div class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 max-w-2xl">
                            <template x-for="(car, idx) in carsList" :key="idx">
                                <button x-show="categoryFilter === 'ALL' || car.categoryTag === categoryFilter"
                                        @click="selectCar(idx)" 
                                        type="button"
                                        :class="selectedCarIndex === idx ? 'bg-cyan-500 text-slate-950 font-black shadow-lg shadow-cyan-500/40 border-cyan-400 scale-105 ring-2 ring-cyan-300' : 'bg-slate-800/80 hover:bg-slate-700 text-slate-300 border-slate-700'"
                                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all border flex items-center gap-1.5 cursor-pointer">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="selectedCarIndex === idx ? 'bg-slate-950' : 'bg-cyan-400'"></span>
                                    <span x-text="car.tabLabel"></span>
                                    <span class="text-[9px] font-mono px-1 py-0.5 rounded font-bold" :class="selectedCarIndex === idx ? 'bg-slate-900 text-cyan-300' : 'bg-white/10 text-amber-300'" x-text="car.zeroToHundred + 's'"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: SMART SENSE RADAR & TELEMETRY SPECS (3 cols) -->
                <div class="lg:col-span-3 flex flex-col items-center lg:items-end justify-center gap-6 order-3">
                    
                    <!-- ADAS SmartSense Sonar Radar Scanner -->
                    <div class="relative w-44 h-44 sm:w-48 sm:h-48 flex items-center justify-center bg-slate-950/80 rounded-full border border-cyan-500/30 overflow-hidden shadow-inner">
                        <!-- Radar Circles -->
                        <div class="absolute inset-2 border border-cyan-500/20 rounded-full"></div>
                        <div class="absolute inset-8 border border-cyan-500/25 rounded-full"></div>
                        <div class="absolute inset-14 border border-cyan-500/30 rounded-full"></div>
                        
                        <!-- Radar Crosshairs -->
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="w-full h-[1px] bg-cyan-500/20"></div>
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="h-full w-[1px] bg-cyan-500/20"></div>
                        </div>

                        <!-- Rotating Radar Sweep Line -->
                        <div class="radar-sweep"></div>

                        <!-- Radar Target Blips -->
                        <div class="absolute top-10 right-12 w-2 h-2 rounded-full bg-emerald-400 animate-ping"></div>
                        <div class="absolute bottom-12 left-10 w-2 h-2 rounded-full bg-amber-400 animate-ping"></div>

                        <!-- Center Car Silhouette Indicator -->
                        <div class="relative z-10 text-[9px] font-mono text-cyan-400 uppercase font-black tracking-widest text-center">
                            <span>SMARTSENSE</span><br>
                            <span class="text-white">ACTIVE 360°</span>
                        </div>
                    </div>

                    <!-- Telemetry Stats Cards (Official hyundai.com specs) -->
                    <div class="w-full flex flex-col gap-2">
                        <div class="bg-white/5 border border-white/10 rounded-xl p-2.5 flex items-center justify-between">
                            <span class="text-xs text-slate-400">Top Speed Resmi:</span>
                            <span class="font-mono font-bold text-amber-400 text-xs sm:text-sm" x-text="currentCar.topSpeed + ' KM / H'"></span>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-xl p-2.5 flex items-center justify-between">
                            <span class="text-xs text-slate-400">Efisiensi / Range:</span>
                            <span class="font-mono font-bold text-cyan-300 text-xs sm:text-sm" x-text="currentCar.range"></span>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-xl p-2.5 flex items-center justify-between">
                            <span class="text-xs text-slate-400">Sistem Penggerak:</span>
                            <span class="font-mono font-bold text-emerald-400 text-xs sm:text-sm" x-text="currentCar.drivetrain"></span>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-xl p-2.5 flex items-center justify-between">
                            <span class="text-xs text-slate-400">Garansi Pabrik:</span>
                            <span class="font-mono font-bold text-white text-xs sm:text-sm" x-text="currentCar.warranty"></span>
                        </div>
                    </div>

                    <!-- Action Button: Konsultasi Unit Ini -->
                    <a :href="'https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '6281330135013')) }}?text=Halo%20Nico,%20saya%20tertarik%20dengan%20' + encodeURIComponent(currentCar.name) + '%20setelah%20mencoba%20Motion%20Lab%20Showcase.'" 
                       target="_blank" 
                       class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl font-black text-xs uppercase tracking-widest text-center transition-all shadow-lg shadow-emerald-600/30 flex items-center justify-center gap-2 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
                        <span>Konsultasi Unit Ini via WA</span>
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- 🎬 MODAL CINEMATIC MOTION GRAPHIC REEL (60-DETIK STORYBOARD PLAYER) -->
    <div x-show="openReelModal" 
         x-cloak
         @keydown.escape.window="closeReel()"
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-black/90 backdrop-blur-2xl">
        
        <div class="relative w-full max-w-4xl bg-[#080d1a] border border-cyan-500/40 rounded-3xl overflow-hidden shadow-2xl flex flex-col"
             @click.away="closeReel()">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 bg-slate-900/60">
                <div class="flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-ping"></span>
                    <div>
                        <h4 class="text-sm sm:text-base font-black uppercase tracking-wider text-white">AutoShow Pro — Cinematic Motion Reel</h4>
                        <span class="text-[10px] text-slate-400 font-mono">SCENE <span x-text="currentScene + 1"></span> DARI <span x-text="scenes.length"></span>: <span class="text-cyan-400" x-text="scenes[currentScene]?.title || ''"></span></span>
                    </div>
                </div>
                <button @click="closeReel()" 
                        type="button" 
                        class="p-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Cinematic Storyboard Viewport -->
            <div class="relative w-full h-[360px] sm:h-[420px] bg-gradient-to-b from-[#030712] via-[#070e20] to-[#030712] flex items-center justify-center overflow-hidden p-6 select-none">
                
                <!-- Background Grid Animation -->
                <div class="absolute inset-0 bg-[radial-gradient(#0ea5e9_1px,transparent_1px)] [background-size:28px_28px] opacity-20"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-black/70 pointer-events-none"></div>

                <!-- DYNAMIC SCENES (Managed from Filament Admin -> System Settings) -->
                <template x-for="(scene, idx) in scenes" :key="idx">
                    <div x-show="currentScene === idx" 
                         x-transition:enter="transition ease-out duration-700 transform"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-6"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         class="text-center max-w-xl relative z-10 w-full px-2">
                        
                        <!-- Dynamic Icon with Custom Color -->
                        <div class="w-20 h-20 mx-auto mb-6 rounded-3xl flex items-center justify-center shadow-lg transition-all"
                             :class="{
                                'bg-rose-500/10 border border-rose-500/30 text-rose-400 shadow-rose-500/20': scene.color === 'rose',
                                'bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 shadow-cyan-500/20': scene.color === 'cyan',
                                'bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 shadow-emerald-500/20': scene.color === 'emerald',
                                'bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 shadow-indigo-500/20': scene.color === 'indigo',
                                'bg-amber-500/10 border border-amber-500/30 text-amber-400 shadow-amber-500/20': scene.color === 'amber'
                             }">
                            <template x-if="scene.icon === 'document'">
                                <svg class="w-10 h-10 animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                            </template>
                            <template x-if="scene.icon === 'showroom'">
                                <svg class="w-10 h-10 animate-spin" style="animation-duration: 8s;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m4.93 4.93 4.24 4.24"/><path d="m14.83 9.17 4.24-4.24"/><path d="m14.83 14.83 4.24 4.24"/><path d="m9.17 14.83-4.24 4.24"/></svg>
                            </template>
                            <template x-if="scene.icon === 'whatsapp'">
                                <svg class="w-10 h-10 animate-pulse" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
                            </template>
                            <template x-if="scene.icon === 'analytics'">
                                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                            </template>
                            <template x-if="scene.icon === 'cta'">
                                <svg class="w-10 h-10 animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            </template>
                        </div>

                        <!-- Badge -->
                        <span class="text-xs font-mono font-bold uppercase tracking-widest block mb-2"
                              :class="{
                                'text-rose-400': scene.color === 'rose',
                                'text-cyan-400': scene.color === 'cyan',
                                'text-emerald-400': scene.color === 'emerald',
                                'text-indigo-400': scene.color === 'indigo',
                                'text-amber-400': scene.color === 'amber'
                              }"
                              x-text="scene.badge"></span>

                        <!-- Headline -->
                        <h3 class="text-2xl sm:text-3xl font-black text-white mb-3" x-text="scene.title"></h3>

                        <!-- Description -->
                        <p class="text-slate-300 text-sm sm:text-base font-light leading-relaxed mb-6" x-text="scene.description"></p>

                        <!-- Call To Action Button on last scene or CTA icon -->
                        <template x-if="scene.icon === 'cta' || idx === scenes.length - 1">
                            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-2">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '6281330135013')) }}?text=Halo%20Nico,%20saya%20tertarik%20dengan%20AutoShow%20Pro." 
                                   target="_blank"
                                   class="w-full sm:w-auto px-8 py-3.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-full font-black text-xs uppercase tracking-widest shadow-xl shadow-emerald-600/30 transition-all flex items-center justify-center gap-2">
                                    <span>Hubungi Sales Nico</span>
                                </a>
                                <button @click="closeReel()" 
                                        type="button" 
                                        class="w-full sm:w-auto px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white rounded-full font-bold text-xs uppercase tracking-widest transition-all">
                                    Tutup Preview
                                </button>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Modal Playback Controls & Progress Bar -->
            <div class="p-4 sm:p-6 bg-slate-950 border-t border-slate-800 flex flex-col gap-4">
                
                <!-- Timeline Progress Bar -->
                <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden flex">
                    <template x-for="(scene, idx) in scenes" :key="idx">
                        <div class="h-full flex-1 border-r border-slate-900 transition-all duration-300"
                             :class="currentScene >= idx ? 'bg-gradient-to-r from-cyan-400 to-blue-500' : 'bg-slate-800'"></div>
                    </template>
                </div>

                <!-- Control Buttons -->
                <div class="flex items-center justify-between">
                    <button @click="prevScene()" 
                            :disabled="currentScene === 0"
                            class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white disabled:opacity-30 disabled:cursor-not-allowed flex items-center gap-1.5 transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
                        <span>Prev Scene</span>
                    </button>

                    <!-- Auto Play / Pause Toggle -->
                    <button @click="toggleReelPlay()" 
                            type="button" 
                            class="px-5 py-2 rounded-xl text-xs font-black uppercase tracking-wider bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 flex items-center gap-2 transition-all">
                        <template x-if="reelPlaying">
                            <span class="flex items-center gap-2 text-cyan-400">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                                <span>Pause</span>
                            </span>
                        </template>
                        <template x-if="!reelPlaying">
                            <span class="flex items-center gap-2 text-white">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                <span>Putar Otomatis</span>
                            </span>
                        </template>
                    </button>

                    <button @click="nextScene()" 
                            :disabled="currentScene === scenes.length - 1"
                            class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white disabled:opacity-30 disabled:cursor-not-allowed flex items-center gap-1.5 transition-colors">
                        <span>Next Scene</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- Custom CSS for Cyber Scanners & Sweeps -->
<style>
    @keyframes laserSweep {
        0% { left: 0%; opacity: 0; }
        20% { opacity: 1; }
        80% { opacity: 1; }
        100% { left: 95%; opacity: 0; }
    }
    .laser-scanner {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, transparent, #38bdf8 40%, #ffffff 50%, #38bdf8 60%, transparent);
        box-shadow: 0 0 15px #38bdf8, 0 0 30px #38bdf8;
        animation: laserSweep 3.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
    @keyframes radarRotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .radar-sweep {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: conic-gradient(from 0deg, rgba(6, 182, 212, 0.4) 0deg, transparent 60deg, transparent 360deg);
        animation: radarRotate 3s linear infinite;
    }
</style>

<!-- Motion Lab JavaScript Component -->
<script>
    function motionLab() {
        return {
            driveMode: 'sport',
            currentSpeed: 0,
            isAccelerating: false,
            accelStartTime: 0,
            achievedTime: null,
            displayTimer: '0.00s',
            soundEnabled: false,
            audioCtx: null,
            engineOsc: null,
            engineGain: null,
            openReelModal: false,
            currentScene: 0,
            reelPlaying: false,
            reelTimer: null,
            selectedCarIndex: 0,
            categoryFilter: 'ALL',

            get topMaxSpeed() {
                return this.currentCar?.topSpeed || 200;
            },

            get modeColor() {
                return this.driveMode === 'n_mode' ? '#f43f5e' : (this.driveMode === 'sport' ? '#f59e0b' : '#06b6d4');
            },

            scenes: @json($motionScenes),
            sceneDuration: {{ $sceneDuration * 1000 }},

            // 12 Hyundai Indonesia Official Models & Technical Specs (from hyundai.com/id/id)
            carsList: [
                {
                    name: 'IONIQ 5 Long Range Signature',
                    subtitle: 'E-GMP High-Voltage Pure Electric Architecture',
                    tabLabel: 'IONIQ 5',
                    categoryTag: 'EV',
                    category: 'PURE ELECTRIC',
                    platform: 'E-GMP EV PLATFORM',
                    power: '217 PS (160 kW)',
                    torque: '350 Nm Instant',
                    range: '481 KM (NEDC)',
                    topSpeed: 185,
                    zeroToHundred: '7.4',
                    nModeTime: '5.2',
                    drivetrain: 'Permanent Magnet Synchronous Motor',
                    warranty: '8 Tahun / 160.000 KM Baterai',
                    image: '{{ asset("cars/ioniq-5.png") }}'
                },
                {
                    name: 'IONIQ 5 N High-Performance EV',
                    subtitle: 'Track-Ready 800V Dual Motor with N Grin Boost',
                    tabLabel: 'IONIQ 5 N',
                    categoryTag: 'EV',
                    category: 'HIGH-PERFORMANCE EV',
                    platform: 'E-GMP SPORT CHASSIS',
                    power: '650 PS (NGB Active)',
                    torque: '770 Nm High-Torque',
                    range: '448 KM / Charge',
                    topSpeed: 260,
                    zeroToHundred: '3.4',
                    nModeTime: '3.4',
                    drivetrain: 'Dual Motor All-Wheel Drive (AWD)',
                    warranty: '8 Tahun / 160.000 KM Baterai',
                    image: '{{ asset("cars/ioniq5n.png") }}'
                },
                {
                    name: 'The all-new KONA Electric',
                    subtitle: 'Pixelated Seamless Horizon with 66 kWh Battery',
                    tabLabel: 'KONA Electric',
                    categoryTag: 'EV',
                    category: 'PURE ELECTRIC',
                    platform: 'K-EV NEXT-GEN',
                    power: '217 PS (160 kW)',
                    torque: '255 Nm Instant',
                    range: '549 KM (NEDC)',
                    topSpeed: 167,
                    zeroToHundred: '7.8',
                    nModeTime: '7.8',
                    drivetrain: 'Front-Wheel Drive Electric Motor',
                    warranty: '8 Tahun / 160.000 KM Baterai',
                    image: '{{ asset("cars/all-new-kona-electric.png") }}'
                },
                {
                    name: 'IONIQ 9 Flagship 3-Row EV',
                    subtitle: 'Ultra-Luxury 110.3 kWh Dual Motor AWD',
                    tabLabel: 'IONIQ 9',
                    categoryTag: 'EV',
                    category: 'LUXURY ELECTRIC SUV',
                    platform: 'E-GMP EXTENDED PLATFORM',
                    power: '313 PS Combined',
                    torque: '605 Nm AWD Torque',
                    range: '620 KM (WLTP)',
                    topSpeed: 200,
                    zeroToHundred: '5.2',
                    nModeTime: '5.2',
                    drivetrain: 'Dual Motor e-AWD',
                    warranty: '8 Tahun Garansi Baterai EV',
                    image: '{{ asset("cars/ioniq9.png") }}'
                },
                {
                    name: 'The all-new PALISADE Hybrid',
                    subtitle: 'Smartstream 2.5T Turbo Hybrid with HTRAC AWD',
                    tabLabel: 'PALISADE Hybrid',
                    categoryTag: 'HEV',
                    category: 'LUXURY TURBO HYBRID',
                    platform: 'N3 HYBRID PLATFORM',
                    power: '262 PS Combined',
                    torque: '353 Nm Combined',
                    range: '1.050 KM / Tank',
                    topSpeed: 210,
                    zeroToHundred: '7.8',
                    nModeTime: '7.5',
                    drivetrain: '2.5L Turbo Hybrid + E-Motor + AWD',
                    warranty: '5 Tahun Garansi Mesin & Elektrik',
                    image: '{{ asset("cars/all-new-palisade-hybrid.png") }}'
                },
                {
                    name: 'The all-new SANTA FE Hybrid',
                    subtitle: '1.6T Turbo Hybrid with Curved Panoramic Cockpit',
                    tabLabel: 'SANTA FE Hybrid',
                    categoryTag: 'HEV',
                    category: 'HYBRID SUV',
                    platform: 'N3 GLOBAL ARCHITECTURE',
                    power: '235 PS Combined',
                    torque: '367 Nm Combined',
                    range: '980 KM / Tank',
                    topSpeed: 190,
                    zeroToHundred: '8.2',
                    nModeTime: '8.0',
                    drivetrain: 'Smartstream 1.6T-GDi HEV',
                    warranty: '5 Tahun Garansi Pabrik',
                    image: '{{ asset("cars/all-new-santa-fe.png") }}'
                },
                {
                    name: 'PALISADE 2.2 CRDi Diesel',
                    subtitle: 'Flagship Luxury 3-Row VIP Captain Seat',
                    tabLabel: 'PALISADE Diesel',
                    categoryTag: 'SUV',
                    category: 'FLAGSHIP DIESEL SUV',
                    platform: 'N3 MONOCOQUE',
                    power: '200 PS / 3.800 RPM',
                    torque: '440 Nm / 1.750 - 2.750 RPM',
                    range: '850 KM / Tank',
                    topSpeed: 190,
                    zeroToHundred: '9.2',
                    nModeTime: '9.0',
                    drivetrain: '2.2L e-VGT CRDi + 8-Speed AT',
                    warranty: '4 Tahun / 100.000 KM Garansi',
                    image: '{{ asset("cars/palisade.png") }}'
                },
                {
                    name: 'CRETA N Line 1.5 Turbo GDI',
                    subtitle: 'Sport Tuned Suspension & 7-Speed Dual Clutch (DCT)',
                    tabLabel: 'CRETA N Line',
                    categoryTag: 'SUV',
                    category: 'SPORT COMPACT SUV',
                    platform: 'K2 SPORT DYNAMICS',
                    power: '160 PS / 5.500 RPM',
                    torque: '253 Nm / 1.500 - 3.500 RPM',
                    range: '680 KM / Tank',
                    topSpeed: 195,
                    zeroToHundred: '8.9',
                    nModeTime: '8.7',
                    drivetrain: '1.5 Turbo GDI + 7-DCT',
                    warranty: '4 Tahun Garansi Resmi',
                    image: '{{ asset("cars/creta-n-line.png") }}'
                },
                {
                    name: 'The new CRETA Smartstream',
                    subtitle: 'Dynamic Urban Crossover with Bose Premium Sound',
                    tabLabel: 'The new CRETA',
                    categoryTag: 'SUV',
                    category: 'URBAN COMPACT SUV',
                    platform: 'K2 ARCHITECTURE',
                    power: '115 PS / 6.300 RPM',
                    torque: '143.8 Nm / 4.500 RPM',
                    range: '720 KM / Tank',
                    topSpeed: 170,
                    zeroToHundred: '10.4',
                    nModeTime: '10.2',
                    drivetrain: 'Smartstream G1.5 MPI + IVT',
                    warranty: '4 Tahun Garansi Resmi',
                    image: '{{ asset("cars/creta.png") }}'
                },
                {
                    name: 'STARGAZER Cartenz Pro',
                    subtitle: 'Smart Family Cruiser with Bluelink Connected Car',
                    tabLabel: 'STARGAZER Cartenz',
                    categoryTag: 'MPV',
                    category: 'FAMILY LUXURY MPV',
                    platform: 'K2 MULTI-PURPOSE',
                    power: '115 PS / 6.300 RPM',
                    torque: '143.8 Nm / 4.500 RPM',
                    range: '750 KM / Tank',
                    topSpeed: 170,
                    zeroToHundred: '10.7',
                    nModeTime: '10.5',
                    drivetrain: 'Smartstream G1.5 + IVT',
                    warranty: '4 Tahun Service Gratis',
                    image: '{{ asset("cars/stargazer-cartenz.png") }}'
                },
                {
                    name: 'STARGAZER Cartenz X',
                    subtitle: 'Dedicated Crossover Cladding & 205mm Clearance',
                    tabLabel: 'STARGAZER X',
                    categoryTag: 'MPV',
                    category: 'CROSSOVER MPV',
                    platform: 'K2 REINFORCED CROSSOVER',
                    power: '115 PS / 6.300 RPM',
                    torque: '143.8 Nm / 4.500 RPM',
                    range: '740 KM / Tank',
                    topSpeed: 170,
                    zeroToHundred: '10.9',
                    nModeTime: '10.7',
                    drivetrain: 'Smartstream G1.5 + IVT',
                    warranty: '4 Tahun Service Gratis',
                    image: '{{ asset("cars/stargazer-cartenz-x.png") }}'
                },
                {
                    name: 'The new STARIA 2.2 CRDi',
                    subtitle: 'Futuristic Spaceship MPV with VIP Relaxation Seats',
                    tabLabel: 'STARIA',
                    categoryTag: 'MPV',
                    category: 'FUTURISTIC LUXURY MPV',
                    platform: 'N3 PREMIUM MPV',
                    power: '177 PS / 3.800 RPM',
                    torque: '430 Nm / 1.500 - 2.500 RPM',
                    range: '820 KM / Tank',
                    topSpeed: 185,
                    zeroToHundred: '11.2',
                    nModeTime: '11.0',
                    drivetrain: '2.2L CRDi Diesel + 8-Speed AT',
                    warranty: '4 Tahun Garansi Resmi',
                    image: '{{ asset("cars/the-new-staria.png") }}'
                }
            ],

            get currentCar() {
                return this.carsList[this.selectedCarIndex] || this.carsList[0];
            },

            init() {
                this.initBackgroundCanvas();
                this.startPhysicsLoop();

                // Listen to external triggers (e.g. from hero button)
                window.addEventListener('open-motion-reel', () => {
                    this.openReelModal = true;
                    this.startReel();
                });

                // Global release listener so pointer release anywhere stops acceleration
                window.addEventListener('pointerup', () => {
                    if (this.isAccelerating) {
                        this.stopAccelerating();
                    }
                });
            },

            startPhysicsLoop() {
                let lastTime = performance.now();

                const update = (now) => {
                    const dt = Math.min(0.1, (now - lastTime) / 1000);
                    lastTime = now;

                    const car = this.currentCar;
                    if (!car) {
                        requestAnimationFrame(update);
                        return;
                    }

                    // Official 0-100 time from hyundai.com
                    let baseSpec = parseFloat(car.zeroToHundred) || 7.4;
                    let targetZeroToHundred = baseSpec;

                    // Mode adjustment:
                    // Sport: exact factory spec
                    // Eco: 15% gentler (longer time)
                    // N-Mode: uses N-Grin / Sport+ time if specified (e.g. Ioniq 5 AWD 5.2s or Ioniq 5 N 3.4s)
                    if (this.driveMode === 'eco') {
                        targetZeroToHundred = baseSpec * 1.15;
                    } else if (this.driveMode === 'n_mode' && car.nModeTime) {
                        targetZeroToHundred = parseFloat(car.nModeTime);
                    }

                    if (this.isAccelerating) {
                        const elapsed = (now - this.accelStartTime) / 1000;

                        // Power curve: EV delivers instant peak torque (gamma 0.82), ICE/Hybrid progressive (gamma 0.96)
                        const gamma = (car.categoryTag === 'EV') ? 0.82 : 0.96;

                        if (elapsed <= targetZeroToHundred) {
                            // Perfectly hits 100 km/h at elapsed == targetZeroToHundred!
                            this.currentSpeed = Math.min(100, 100 * Math.pow(elapsed / targetZeroToHundred, gamma));
                            this.displayTimer = elapsed.toFixed(2) + 's';
                        } else {
                            // 100 km/h reached!
                            if (!this.achievedTime) {
                                this.achievedTime = targetZeroToHundred.toFixed(2) + 's';
                                this.displayTimer = this.achievedTime;
                                this.playTone(880, 0.25);
                            }
                            // Above 100 km/h, climb toward topSpeed
                            const extraTime = elapsed - targetZeroToHundred;
                            const remaining = Math.max(0, car.topSpeed - 100);
                            const added = remaining * (1 - Math.exp(-extraTime / 6.0));
                            this.currentSpeed = Math.min(car.topSpeed, 100 + added);
                        }
                    } else {
                        // Smooth deceleration when pedal released
                        if (this.currentSpeed > 0) {
                            this.currentSpeed = Math.max(0, this.currentSpeed - 32 * dt);
                            if (this.currentSpeed === 0 && !this.achievedTime) {
                                this.displayTimer = '0.00s';
                            }
                        }
                    }

                    this.updateEngineSound();
                    requestAnimationFrame(update);
                };

                requestAnimationFrame(update);
            },

            selectCar(idx) {
                this.selectedCarIndex = idx;
                this.isAccelerating = false;
                this.currentSpeed = 0;
                this.achievedTime = null;
                this.displayTimer = '0.00s';
                this.stopEngineSound();
                this.playTone(440 + (idx % 6) * 60, 0.08);
            },

            setDriveMode(mode) {
                this.driveMode = mode;
                this.achievedTime = null;
                this.playTone(mode === 'eco' ? 330 : (mode === 'sport' ? 550 : 880), 0.12);
            },

            startAccelerating() {
                if (this.isAccelerating) return;
                this.isAccelerating = true;
                this.accelStartTime = performance.now();
                this.achievedTime = null;
                this.displayTimer = '0.00s';
                this.initAudio();
                if (this.soundEnabled) {
                    this.startEngineSound();
                }
            },

            stopAccelerating() {
                if (!this.isAccelerating) return;
                this.isAccelerating = false;
                this.stopEngineSound();
            },

            // Web Audio API Synthesizer (Zero External Dependencies)
            initAudio() {
                if (!this.audioCtx) {
                    const AudioContext = window.AudioContext || window.webkitAudioContext;
                    if (AudioContext) {
                        this.audioCtx = new AudioContext();
                    }
                }
                if (this.audioCtx && this.audioCtx.state === 'suspended') {
                    this.audioCtx.resume();
                }
            },

            toggleSound() {
                this.initAudio();
                this.soundEnabled = !this.soundEnabled;
                if (this.soundEnabled) {
                    this.playTone(600, 0.15);
                } else {
                    this.stopEngineSound();
                }
            },

            playTone(freq, duration) {
                if (!this.soundEnabled) return;
                try {
                    this.initAudio();
                    if (!this.audioCtx) return;
                    const osc = this.audioCtx.createOscillator();
                    const gain = this.audioCtx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, this.audioCtx.currentTime);
                    gain.gain.setValueAtTime(0.08, this.audioCtx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.001, this.audioCtx.currentTime + duration);
                    osc.connect(gain);
                    gain.connect(this.audioCtx.destination);
                    osc.start();
                    osc.stop(this.audioCtx.currentTime + duration);
                } catch(e) {}
            },

            startEngineSound() {
                if (!this.soundEnabled || !this.audioCtx) return;
                try {
                    if (this.engineOsc) return;
                    this.engineOsc = this.audioCtx.createOscillator();
                    this.engineGain = this.audioCtx.createGain();

                    this.engineOsc.type = this.driveMode === 'n_mode' ? 'sawtooth' : 'triangle';
                    this.engineOsc.frequency.setValueAtTime(80, this.audioCtx.currentTime);
                    this.engineGain.gain.setValueAtTime(0.01, this.audioCtx.currentTime);
                    this.engineGain.gain.linearRampToValueAtTime(0.08, this.audioCtx.currentTime + 0.1);

                    this.engineOsc.connect(this.engineGain);
                    this.engineGain.connect(this.audioCtx.destination);
                    this.engineOsc.start();
                } catch(e) {}
            },

            updateEngineSound() {
                if (!this.soundEnabled || !this.engineOsc || !this.audioCtx) return;
                try {
                    const ratio = Math.min(1, Math.max(0, this.currentSpeed / this.topMaxSpeed));
                    const targetFreq = 80 + ratio * (this.driveMode === 'n_mode' ? 380 : 240);
                    this.engineOsc.frequency.setTargetAtTime(targetFreq, this.audioCtx.currentTime, 0.05);
                } catch(e) {}
            },

            stopEngineSound() {
                if (!this.engineOsc || !this.audioCtx) return;
                try {
                    if (this.engineGain) {
                        this.engineGain.gain.linearRampToValueAtTime(0.001, this.audioCtx.currentTime + 0.2);
                    }
                    setTimeout(() => {
                        if (this.engineOsc) {
                            try {
                                this.engineOsc.stop();
                                this.engineOsc.disconnect();
                            } catch(e) {}
                            this.engineOsc = null;
                            this.engineGain = null;
                        }
                    }, 200);
                } catch(e) {
                    this.engineOsc = null;
                    this.engineGain = null;
                }
            },

            // Motion Reel Timeline Controls
            startReel() {
                this.currentScene = 0;
                this.reelPlaying = true;
                this.scheduleNextScene();
            },

            scheduleNextScene() {
                clearTimeout(this.reelTimer);
                if (!this.reelPlaying) return;
                this.reelTimer = setTimeout(() => {
                    if (this.currentScene < this.scenes.length - 1) {
                        this.currentScene++;
                        this.scheduleNextScene();
                    } else {
                        this.reelPlaying = false;
                    }
                }, this.sceneDuration || 6000);
            },

            nextScene() {
                if (this.currentScene < this.scenes.length - 1) {
                    this.currentScene++;
                    this.playTone(520, 0.08);
                    if (this.reelPlaying) this.scheduleNextScene();
                }
            },

            prevScene() {
                if (this.currentScene > 0) {
                    this.currentScene--;
                    this.playTone(400, 0.08);
                    if (this.reelPlaying) this.scheduleNextScene();
                }
            },

            toggleReelPlay() {
                this.reelPlaying = !this.reelPlaying;
                if (this.reelPlaying) {
                    this.scheduleNextScene();
                } else {
                    clearTimeout(this.reelTimer);
                }
            },

            closeReel() {
                this.openReelModal = false;
                this.reelPlaying = false;
                clearTimeout(this.reelTimer);
            },

            // 60 FPS Particle Cyber Grid Canvas
            initBackgroundCanvas() {
                const canvas = document.getElementById('motionCanvas');
                if (!canvas) return;
                const ctx = canvas.getContext('2d');
                let width = canvas.width = canvas.offsetWidth;
                let height = canvas.height = canvas.offsetHeight;

                window.addEventListener('resize', () => {
                    if (!canvas) return;
                    width = canvas.width = canvas.offsetWidth;
                    height = canvas.height = canvas.offsetHeight;
                });

                const particles = [];
                const particleCount = 45;

                for (let i = 0; i < particleCount; i++) {
                    particles.push({
                        x: Math.random() * width,
                        y: Math.random() * height,
                        vx: (Math.random() - 0.5) * 0.8,
                        vy: -Math.random() * 1.2 - 0.3,
                        size: Math.random() * 2 + 1,
                        alpha: Math.random() * 0.5 + 0.2
                    });
                }

                const render = () => {
                    ctx.clearRect(0, 0, width, height);

                    const speedMultiplier = this.driveMode === 'n_mode' ? 2.8 : (this.driveMode === 'sport' ? 1.8 : 1.0);
                    const strokeColor = this.driveMode === 'n_mode' ? 'rgba(244, 63, 94, 0.15)' : (this.driveMode === 'sport' ? 'rgba(245, 158, 11, 0.15)' : 'rgba(6, 182, 212, 0.15)');
                    const particleColor = this.driveMode === 'n_mode' ? '244, 63, 94' : (this.driveMode === 'sport' ? '245, 158, 11' : '6, 182, 212');

                    particles.forEach(p => {
                        p.x += p.vx * speedMultiplier;
                        p.y += p.vy * speedMultiplier;

                        if (p.y < 0) {
                            p.y = height;
                            p.x = Math.random() * width;
                        }
                        if (p.x < 0) p.x = width;
                        if (p.x > width) p.x = 0;

                        ctx.fillStyle = `rgba(${particleColor}, ${p.alpha})`;
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                        ctx.fill();
                    });

                    // Draw connecting tech lines
                    ctx.strokeStyle = strokeColor;
                    ctx.lineWidth = 0.5;
                    for (let i = 0; i < particles.length; i++) {
                        for (let j = i + 1; j < particles.length; j++) {
                            const dx = particles[i].x - particles[j].x;
                            const dy = particles[i].y - particles[j].y;
                            const dist = Math.sqrt(dx * dx + dy * dy);
                            if (dist < 90) {
                                ctx.beginPath();
                                ctx.moveTo(particles[i].x, particles[i].y);
                                ctx.lineTo(particles[j].x, particles[j].y);
                                ctx.stroke();
                            }
                        }
                    }

                    requestAnimationFrame(render);
                };

                requestAnimationFrame(render);
            }
        };
    }
</script>
