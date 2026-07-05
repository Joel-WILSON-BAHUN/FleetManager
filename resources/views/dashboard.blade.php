<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FleetManager - Système Intégral</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Manrope', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }
        .glass-sidebar {
            background: rgba(30, 58, 138, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body class="h-screen w-screen flex m-0 overflow-hidden bg-gradient-to-br from-[#f4f7fc] to-[#e2e8f0]">

    <div id="sidebar" class="fixed inset-y-0 left-0 w-64 md:relative z-30 glass-sidebar flex flex-col justify-between text-white p-5 shadow-xl -translate-x-full md:translate-x-0">
        <div>
            <div class="flex items-center justify-between mb-8 px-2">
                <div class="flex items-center space-x-3">
                    <i class="fa-solid fa-car-rear text-2xl text-blue-400"></i>
                    <span id="logo-text" class="text-xl font-extrabold tracking-wider uppercase transition-opacity duration-200">FleetManager</span>
                </div>
                <button onclick="toggleSidebar()" class="hidden md:block text-blue-200 hover:text-white cursor-pointer p-1 rounded-lg hover:bg-white/10">
                    <i id="toggle-icon" class="fa-solid fa-chevron-left text-sm"></i>
                </button>
            </div>

            <nav class="space-y-1">
                <button onclick="switchTab('dashboard-tab', this)" class="nav-btn w-full flex items-center space-x-3 bg-white/10 text-white px-4 py-3 rounded-xl font-semibold text-sm transition-all cursor-pointer text-left">
                    <i class="fa-solid fa-chart-pie w-5 text-blue-300 text-base"></i>
                    <span class="nav-label">Tableau de bord</span>
                </button>
                <button onclick="switchTab('vehicles-tab', this)" class="nav-btn w-full flex items-center space-x-3 text-blue-100 hover:bg-white/5 hover:text-white px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer text-left group">
                    <i class="fa-solid fa-truck w-5 text-blue-300 group-hover:scale-110 transition-transform text-base"></i>
                    <span class="nav-label">Gestion Véhicules</span>
                </button>
                <button onclick="switchTab('drivers-tab', this)" class="nav-btn w-full flex items-center space-x-3 text-blue-100 hover:bg-white/5 hover:text-white px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer text-left group">
                    <i class="fa-solid fa-users w-5 text-blue-300 group-hover:scale-110 transition-transform text-base"></i>
                    <span class="nav-label">Gestion Chauffeurs</span>
                </button>
                <button onclick="switchTab('assignments-tab', this)" class="nav-btn w-full flex items-center space-x-3 text-blue-100 hover:bg-white/5 hover:text-white px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer text-left group">
                    <i class="fa-solid fa-calendar-check w-5 text-blue-300 group-hover:scale-110 transition-transform text-base"></i>
                    <span class="nav-label">Gestion Affectations</span>
                </button>
                <button onclick="switchTab('maintenance-tab', this)" class="nav-btn w-full flex items-center space-x-3 text-blue-100 hover:bg-white/5 hover:text-white px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer text-left group">
                    <i class="fa-solid fa-wrench w-5 text-blue-300 group-hover:scale-110 transition-transform text-base"></i>
                    <span class="nav-label">Gestion Entretiens</span>
                </button>
                <button onclick="switchTab('fuel-tab', this)" class="nav-btn w-full flex items-center space-x-3 text-blue-100 hover:bg-white/5 hover:text-white px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer text-left group">
                    <i class="fa-solid fa-gas-pump w-5 text-blue-300 group-hover:scale-110 transition-transform text-base"></i>
                    <span class="nav-label">Gestion Carburant</span>
                </button>
                <button onclick="switchTab('reporting-tab', this)" class="nav-btn w-full flex items-center space-x-3 text-blue-100 hover:bg-white/5 hover:text-white px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer text-left group">
                    <i class="fa-solid fa-file-invoice-dollar w-5 text-blue-300 group-hover:scale-110 transition-transform text-base"></i>
                    <span class="nav-label">Reporting & Bilans</span>
                </button>
            </nav>
        </div>

        <div class="border-t border-white/10 pt-4 flex flex-col space-y-3">
            <div class="flex items-center space-x-3 px-1">
                <div class="w-9 h-9 min-w-[36px] rounded-full bg-blue-500 flex items-center justify-center font-bold text-white uppercase text-sm border border-white/20 shadow-inner">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
                <div class="overflow-hidden nav-label">
                    <p class="text-xs font-semibold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-blue-300 truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 text-red-300 hover:bg-red-500/10 hover:text-red-200 px-4 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer">
                    <i class="fa-solid fa-right-from-bracket w-5 text-base"></i>
                    <span class="nav-label">Se déconnecter</span>
                </button>
            </form>
        </div>
    </div>

    <div id="sidebar-overlay" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-900/40 z-15 hidden md:hidden backdrop-blur-xs"></div>

    <div class="flex-1 h-full flex flex-col overflow-y-auto no-scrollbar relative p-4 md:p-8">
        
        <div class="absolute w-72 md:w-96 h-72 md:h-96 bg-blue-300/15 rounded-full -top-12 -right-12 blur-3xl pointer-events-none"></div>
        <div class="absolute w-72 md:w-96 h-72 md:h-96 bg-indigo-300/15 rounded-full bottom-20 right-1/4 blur-3xl pointer-events-none"></div>

        <div class="flex justify-between items-center mb-6 md:mb-8 z-10">
            <div class="flex items-center space-x-3">
                <button onclick="toggleMobileSidebar()" class="md:hidden text-[#1e293b] text-xl p-2 rounded-xl bg-white border border-slate-200 shadow-xs cursor-pointer">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <div>
                    <h1 id="page-title" class="text-xl md:text-2xl font-bold text-[#1e293b]">Tableau de Bord Global</h1>
                    <p id="page-subtitle" class="hidden sm:block text-xs text-[#64748b]">Suivi analytique et disponibilité du parc en temps réel</p>
                </div>
            </div>
            
            <div>
                <span class="text-xs font-medium text-[#64748b] bg-white px-3 py-1.5 rounded-lg border border-slate-200 shadow-xs flex items-center">
                    <i class="fa-solid fa-clock text-blue-500 mr-1.5"></i> {{ date('d M Y') }}
                </span>
            </div>
        </div>

        <div class="z-10 flex-1 flex flex-col">
            
            <div id="dashboard-tab" class="tab-content active space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                    <div class="glass-card rounded-2xl p-5 shadow-xs hover:shadow-md transition-all">
                        <div class="flex justify-between items-start">
                            <div><p class="text-xs font-medium text-[#64748b] uppercase tracking-wider">Véhicules</p><h3 class="text-2xl md:text-3xl font-extrabold text-[#1e3a8a] mt-1">100</h3></div>
                            <div class="p-3 bg-blue-500/10 text-blue-600 rounded-xl text-lg"><i class="fa-solid fa-car"></i></div>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-5 shadow-xs hover:shadow-md transition-all">
                        <div class="flex justify-between items-start">
                            <div><p class="text-xs font-medium text-[#64748b] uppercase tracking-wider">Chauffeurs</p><h3 class="text-2xl md:text-3xl font-extrabold text-[#1e3a8a] mt-1">42</h3></div>
                            <div class="p-3 bg-indigo-500/10 text-indigo-600 rounded-xl text-lg"><i class="fa-solid fa-id-card"></i></div>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-5 shadow-xs hover:shadow-md transition-all">
                        <div class="flex justify-between items-start">
                            <div><p class="text-xs font-medium text-[#64748b] uppercase tracking-wider">Entretiens</p><h3 class="text-2xl md:text-3xl font-extrabold text-[#1e3a8a] mt-1">08</h3></div>
                            <div class="p-3 bg-amber-500/10 text-amber-600 rounded-xl text-lg"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-5 shadow-xs hover:shadow-md transition-all">
                        <div class="flex justify-between items-start">
                            <div><p class="text-xs font-medium text-[#64748b] uppercase tracking-wider">Carburant</p><h3 class="text-2xl md:text-3xl font-extrabold text-[#1e3a8a] mt-1">1.2K <span class="text-xs font-normal">L</span></h3></div>
                            <div class="p-3 bg-emerald-500/10 text-emerald-600 rounded-xl text-lg"><i class="fa-solid fa-gas-pump"></i></div>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl p-4 md:p-6 shadow-xs">
                    <h2 class="text-base font-bold text-[#1e293b] mb-4">Flux des Affectations Récentes</h2>
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-left text-sm min-w-[500px]">
                            <thead>
                                <tr class="border-b border-slate-200 text-xs font-bold uppercase text-[#64748b]"><th class="pb-2">Véhicule</th><th class="pb-2">Chauffeur</th><th class="pb-2">Mission</th><th class="pb-2">Statut</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[#334155]">
                                <tr><td class="py-3">Toyota Hilux (G-120-AA)</td><td>Mba Ndong Jean</td><td>Zone Owendo</td><td><span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase">En cours</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="vehicles-tab" class="tab-content space-y-6">
                <div class="glass-card rounded-2xl p-6 shadow-xs">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-base font-bold text-[#1e293b]">Registre Flotte Automobile (100 Véhicules)</h3>
                        <button class="bg-blue-600 text-white text-xs px-4 py-2 rounded-xl font-bold hover:bg-blue-700 transition-all cursor-pointer"><i class="fa-solid fa-plus mr-1.5"></i>Ajouter un véhicule</button>
                    </div>
                    <div class="border border-slate-100 rounded-xl overflow-hidden bg-white/20">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-100/50 text-xs uppercase text-[#64748b]"><tr><th class="p-3">Immatriculation</th><th class="p-3">Marque / Modèle</th><th class="p-3">Type</th><th class="p-3">Statut</th></tr></thead>
                            <tbody class="text-[#334155] divide-y divide-slate-100">
                                <tr><td class="p-3 font-semibold">G-120-AA</td><td class="p-3">Toyota Hilux</td><td class="p-3">Pick-up 4x4</td><td class="p-3"><span class="bg-emerald-100 text-emerald-800 text-[11px] px-2 py-0.5 rounded font-medium">Disponible</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="drivers-tab" class="tab-content space-y-6">
                <div class="glass-card rounded-2xl p-6 shadow-xs">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-base font-bold text-[#1e293b]">Gestion du Personnel Conducteur</h3>
                        <button class="bg-blue-600 text-white text-xs px-4 py-2 rounded-xl font-bold hover:bg-blue-700 transition-all cursor-pointer"><i class="fa-solid fa-user-plus mr-1.5"></i>Enregistrer un chauffeur</button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white/40 border border-white/60 rounded-xl p-4 flex items-center space-x-3 shadow-xs">
                            <div class="w-10 h-10 bg-indigo-600 rounded-full text-white flex items-center justify-center font-bold text-sm">JM</div>
                            <div><h4 class="text-sm font-bold text-[#1e293b]">Jean Mba</h4><p class="text-xs text-[#64748b]">Permis B, C, D · <span class="text-green-600 font-medium">Actif</span></p></div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="assignments-tab" class="tab-content space-y-6">
                <div class="glass-card rounded-2xl p-6 shadow-xs">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-base font-bold text-[#1e293b]">Planning des Missions & Affectations</h3>
                        <button class="bg-blue-600 text-white text-xs px-4 py-2 rounded-xl font-bold hover:bg-blue-700 transition-all cursor-pointer"><i class="fa-solid fa-plus mr-1.5"></i>Nouvelle mission</button>
                    </div>
                    <p class="text-xs text-[#64748b]">Aucune affectation critique en attente de validation.</p>
                </div>
            </div>

            <div id="maintenance-tab" class="tab-content space-y-6">
                <div class="glass-card rounded-2xl p-6 shadow-xs">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-base font-bold text-[#1e293b]">Carnet d'Entretien Mécanique & Alertes</h3>
                        <button class="bg-amber-600 text-white text-xs px-4 py-2 rounded-xl font-bold hover:bg-amber-700 transition-all cursor-pointer"><i class="fa-solid fa-screwdriver-wrench mr-1.5"></i>Créer une fiche atelier</button>
                    </div>
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 flex items-center space-x-2">
                        <i class="fa-solid fa-triangle-exclamation"></i><span>3 véhicules réclament une vidange immédiate (Kilométrage dépassé).</span>
                    </div>
                </div>
            </div>

            <div id="fuel-tab" class="tab-content space-y-6">
                <div class="glass-card rounded-2xl p-6 shadow-xs">
                    <h3 class="text-base font-bold text-[#1e293b] mb-4">Suivi de Consommation & Bons de Carburant</h3>
                    <p class="text-xs text-[#64748b]">Suivi graphique des volumes pompés mensuellement.</p>
                </div>
            </div>

            <div id="reporting-tab" class="tab-content space-y-6">
                <div class="glass-card rounded-2xl p-6 shadow-xs">
                    <h3 class="text-base font-bold text-[#1e293b] mb-4">Rapports d'Activité & Statistiques Décisionnelles</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-white/50 border border-slate-100 rounded-xl"><h4 class="text-sm font-semibold text-[#1e293b] mb-2">Taux de disponibilité flotte</h4><div class="w-full bg-slate-200 h-2.5 rounded-full"><div class="bg-blue-600 h-2.5 rounded-full" style="width: 92%"></div></div><span class="text-[10px] text-slate-500 mt-1 block text-right">92% Opérationnel</span></div>
                        <div class="p-4 bg-white/50 border border-slate-100 rounded-xl"><h4 class="text-sm font-semibold text-[#1e293b] mb-2">Dépenses maintenance mensuelles</h4><p class="text-xl font-black text-red-600">450 000 FCFA</p></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Changement d'onglet fluide et mise à jour dynamique des titres
        function switchTab(tabId, element) {
            // Désactiver tous les onglets
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            // Activer l'onglet ciblé
            document.getElementById(tabId).classList.add('active');

            // Gérer les styles de boutons actifs/inactifs
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('bg-white/10', 'font-semibold');
                btn.classList.add('text-blue-100', 'font-medium');
            });
            element.classList.add('bg-white/10', 'font-semibold');
            element.classList.remove('text-blue-100', 'font-medium');

            // Mise à jour de l'en-tête de la page
            const titleElement = document.getElementById('page-title');
            const subtitleElement = document.getElementById('page-subtitle');
            const labelText = element.querySelector('.nav-label').innerText;

            titleElement.innerText = labelText;
            subtitleElement.innerText = "Module applicatif complet — " + labelText;

            // Fermer automatiquement le menu sur mobile après sélection
            if(window.innerWidth < 768) {
                toggleMobileSidebar();
            }
        }

        // Réduction Sidebar (Desktop)
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const logoText = document.getElementById('logo-text');
            const toggleIcon = document.getElementById('toggle-icon');
            const labels = document.querySelectorAll('.nav-label');

            if (sidebar.classList.contains('w-64')) {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20', 'items-center', 'text-center');
                logoText.classList.add('hidden');
                toggleIcon.classList.replace('fa-chevron-left', 'fa-chevron-right');
                labels.forEach(label => label.classList.add('hidden'));
            } else {
                sidebar.classList.remove('w-20', 'items-center', 'text-center');
                sidebar.classList.add('w-64');
                logoText.classList.remove('hidden');
                toggleIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
                labels.forEach(label => label.classList.remove('hidden'));
            }
        }

        // Sidebar Mobile (Hamburger)
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }
    </script>
</body>
</html>