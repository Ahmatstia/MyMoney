<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 text-white">
        
        <!-- Animated Background -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 right-20 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 left-20 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <!-- Grid Background -->
        <div class="fixed inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:64px_64px] opacity-20 pointer-events-none"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

            <!-- Header -->
            <div class="mb-8 sm:mb-12">
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-2 bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
                    Profile Settings
                </h2>
                <p class="text-gray-400 text-sm sm:text-base">Kelola informasi akun dan keamanan Anda</p>
            </div>

            <!-- Profile Cards Container -->
            <div class="space-y-6">

                <!-- Update Profile Information Card -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl overflow-hidden">
                    <div class="p-6 sm:p-8">
                        <div class="max-w-2xl">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                <!-- Update Password Card -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl overflow-hidden">
                    <div class="p-6 sm:p-8">
                        <div class="max-w-2xl">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                <!-- Delete Account Card -->
                <div class="bg-red-500/5 backdrop-blur-sm border border-red-500/20 rounded-3xl overflow-hidden">
                    <div class="p-6 sm:p-8">
                        <div class="max-w-2xl">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>

            </div>

            <!-- Info Card -->
            <div class="mt-8 bg-blue-500/10 border border-blue-500/30 rounded-2xl p-4">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-blue-400 text-sm font-medium mb-1">Keamanan Data</p>
                        <p class="text-blue-300/80 text-xs">Semua informasi Anda disimpan dengan aman dan terenkripsi.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        /* Override default form styles for dark theme */
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border-radius: 12px !important;
            padding: 12px 16px !important;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: rgba(16, 185, 129, 0.5) !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1) !important;
        }
        
        input[type="text"]::placeholder,
        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: rgba(156, 163, 175, 0.6) !important;
        }
        
        label,
        .text-gray-900 {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 600 !important;
        }
        
        header h2 {
            color: white !important;
            font-size: 1.25rem !important;
            font-weight: 600 !important;
        }
        
        header p,
        .text-gray-600,
        .text-gray-700,
        .text-gray-800 {
            color: rgba(156, 163, 175, 1) !important;
        }
        
        button[type="submit"],
        .inline-flex.items-center.px-4 {
            background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%) !important;
            color: white !important;
            border: none !important;
            padding: 12px 24px !important;
            border-radius: 12px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            cursor: pointer !important;
        }
        
        button[type="submit"]:hover,
        .inline-flex.items-center.px-4:hover {
            transform: scale(1.05) !important;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3) !important;
        }
        
        /* Danger button styling */
        .bg-red-600,
        button.bg-red-600 {
            background: rgba(239, 68, 68, 0.2) !important;
            color: #ef4444 !important;
            border: 1px solid rgba(239, 68, 68, 0.3) !important;
        }
        
        .bg-red-600:hover,
        button.bg-red-600:hover {
            background: rgba(239, 68, 68, 0.3) !important;
            transform: scale(1.05) !important;
        }
        
        /* Secondary button */
        .bg-white {
            background: rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
        }
        
        .bg-white:hover {
            background: rgba(255, 255, 255, 0.15) !important;
        }
        
        /* Success messages */
        .text-green-600 {
            color: #10b981 !important;
        }
        
        /* Error messages */
        .text-red-600 {
            color: #ef4444 !important;
        }
        
        .text-sm.text-red-600 {
            background: rgba(239, 68, 68, 0.1) !important;
            padding: 8px 12px !important;
            border-radius: 8px !important;
            border: 1px solid rgba(239, 68, 68, 0.3) !important;
            margin-top: 8px !important;
            display: inline-block !important;
        }
        
        /* Links */
        a,
        button.underline {
            color: #10b981 !important;
        }
        
        a:hover,
        button.underline:hover {
            color: #14b8a6 !important;
        }
        
        /* Modal styling */
        [x-cloak] {
            display: none !important;
        }
        
        .fixed.inset-0.z-50 {
            background-color: rgba(0, 0, 0, 0.75) !important;
        }
        
        /* Modal content */
        .bg-white.overflow-hidden.shadow-xl {
            background: rgba(15, 23, 42, 0.95) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px) !important;
        }
        
        /* Section spacing */
        section {
            margin-bottom: 0 !important;
        }
        
        section header {
            margin-bottom: 1.5rem !important;
        }
    </style>
</x-app-layout>