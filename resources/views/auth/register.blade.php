<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FleetManager - Inscription</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Manrope', sans-serif; }
        .inner-diagonal {
            clip-path: polygon(0 0, 100% 0, 85% 100%, 0% 100%);
        }
        .glass-input {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.45);
        }
        .glass-input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="h-screen w-screen m-0 flex items-center justify-center bg-gradient-to-tr from-[#0f172a] via-[#1e3a8a] to-[#3b82f6] p-4 relative overflow-hidden">

    <div class="absolute w-96 h-96 bg-blue-500/20 rounded-full top-[-10%] left-[-10%] blur-3xl pointer-events-none"></div>
    <div class="absolute w-[500px] h-[500px] bg-indigo-500/15 rounded-full bottom-[-10%] right-[-10%] blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-5xl h-[600px] bg-white/10 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row z-10">
        
        <div class="hidden md:flex w-1/2 h-full bg-white inner-diagonal flex-col justify-center items-center pr-16 pl-8 text-center select-none">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-blue-50 text-blue-600 mb-5 shadow-xs">
                <i class="fa-solid fa-user-plus text-4xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-[#1e293b] tracking-wider uppercase">FleetManager</h1>
            <p class="text-xs text-[#64748b] mt-1 font-medium max-w-xs">Créez votre profil de gestionnaire et rejoignez l'équipe technique</p>
        </div>

        <div class="flex-1 h-full flex flex-col justify-center px-8 sm:px-12 lg:px-16 text-white relative">
            
            <div class="mb-4">
                <div class="md:hidden inline-flex items-center justify-center w-12 h-12 rounded-full bg-white/10 text-white mb-2">
                    <i class="fa-solid fa-user-plus text-lg"></i>
                </div>
                <h2 class="text-2xl font-bold tracking-tight">Inscription Unique</h2>
                <p class="text-xs text-blue-200 mt-0.5">Enregistrez vos paramètres de connexion.</p>
            </div>

            @if ($errors->any())
                <div class="mb-3 p-2.5 rounded-xl bg-red-500/20 border border-red-500/30 text-xs text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" class="space-y-3">
                @csrf
                
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-blue-200 mb-1">Nom complet</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-white/50">
                            <i class="fa-solid fa-user text-sm"></i>
                        </span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ex: Joël"
                            class="w-full glass-input rounded-xl pl-10 pr-4 py-2.5 text-sm border-0 outline-none">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-blue-200 mb-1">Adresse Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-white/50">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nom@entreprise.ga"
                            class="w-full glass-input rounded-xl pl-10 pr-4 py-2.5 text-sm border-0 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-blue-200 mb-1">Mot de passe</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-white/50">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </span>
                            <input type="password" id="password" name="password" required placeholder="Min. 6 car."
                                class="w-full glass-input rounded-xl pl-10 pr-4 py-2.5 text-sm border-0 outline-none">
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-blue-200 mb-1">Confirmation</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-white/50">
                                <i class="fa-solid fa-shield-check text-sm"></i>
                            </span>
                            <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="••••••••"
                                class="w-full glass-input rounded-xl pl-10 pr-4 py-2.5 text-sm border-0 outline-none">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm py-3.5 rounded-xl shadow-lg transition-all transform active:scale-98 mt-3 cursor-pointer uppercase tracking-wider">
                    Créer mon compte
                </button>
            </form>

            <div class="mt-6 text-center md:text-left border-t border-white/10 pt-3 text-xs text-blue-200">
                Déjà inscrit au registre ? 
                <a href="{{ route('auth.form') }}" class="text-white font-bold hover:underline ml-1">S'authentifier</a>
            </div>
        </div>

    </div>

</body>
</html>