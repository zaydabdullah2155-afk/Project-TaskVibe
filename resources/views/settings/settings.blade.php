
<x-app-layout>
    <div id="settingsPage" class="min-h-screen bg-slate-950 p-6 transition-colors duration-300">
        <div class="max-w-5xl mx-auto">

            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-white setting-title">
                    ⚙️ Pengaturan
                </h1>
                <p class="text-gray-400 mt-2 setting-desc">
                    Kelola preferensi dan kenyamanan penggunaan TaskVibe.
                </p>
            </div>

            <!-- TAMPILAN -->
            <div class="setting-card bg-slate-900 border border-cyan-500/20 rounded-2xl p-6 mb-5">
                <h2 class="setting-title text-white text-lg font-bold mb-2">🎨 Tampilan</h2>
                <p class="setting-desc text-gray-400 text-sm mb-4">Pilih tema aplikasi.</p>

                <select id="theme" class="setting-input bg-slate-800 text-white border border-cyan-500/30 rounded-xl p-3 w-full">
                    <option value="dark">Dark Mode</option>
                    <option value="light">Light Mode</option>
                </select>
            </div>

            <!-- NOTIFIKASI -->
            <div class="setting-card bg-slate-900 border border-cyan-500/20 rounded-2xl p-6 mb-5">
                <h2 class="setting-title text-white text-lg font-bold mb-2">🔔 Notifikasi</h2>
                <p class="setting-desc text-gray-400 text-sm mb-4">Aktifkan atau nonaktifkan notifikasi.</p>

                <label class="setting-title flex items-center gap-3 text-white">
                    <input type="checkbox" id="notifications" checked>
                    Aktifkan notifikasi
                </label>
            </div>

            <!-- SUARA -->
            <div class="setting-card bg-slate-900 border border-cyan-500/20 rounded-2xl p-6 mb-5">
                <h2 class="setting-title text-white text-lg font-bold mb-2">🔊 Suara</h2>
                <p class="setting-desc text-gray-400 text-sm mb-4">Atur suara pengingat dan nada dering.</p>

                <label class="setting-title flex items-center gap-3 text-white mb-4">
                    <input type="checkbox" id="sound" checked>
                    Aktifkan suara
                </label>

                <select id="ringtone" class="setting-input bg-slate-800 text-white border border-cyan-500/30 rounded-xl p-3 w-full">
                    <option value="default">Nada Default</option>
                    <option value="soft">Nada Lembut</option>
                    <option value="alert">Nada Alert</option>
                </select>
            </div>

            <!-- BAHASA -->
            <div class="setting-card bg-slate-900 border border-cyan-500/20 rounded-2xl p-6 mb-5">
                <h2 class="setting-title text-white text-lg font-bold mb-2">🌐 Bahasa</h2>
                <p class="setting-desc text-gray-400 text-sm mb-4">Pilih bahasa aplikasi.</p>

                <select id="language" class="setting-input bg-slate-800 text-white border border-cyan-500/30 rounded-xl p-3 w-full">
                    <option value="id">Indonesia</option>
                    <option value="en">English</option>
                </select>
            </div>

            <!-- PRIVASI -->
            <div class="setting-card bg-slate-900 border border-cyan-500/20 rounded-2xl p-6 mb-5">
                <h2 class="setting-title text-white text-lg font-bold mb-2">🛡️ Privasi</h2>
                <p class="setting-desc text-gray-400 text-sm mb-4">Keamanan akun kamu.</p>

                <div class="setting-input bg-slate-800 border border-cyan-500/20 rounded-xl p-4">
                    <p class="setting-desc text-gray-300 text-sm">
                        Pengaturan keamanan akun akan tersedia di sini.
                    </p>
                </div>
            </div>

            <!-- AKUN -->
            <div class="setting-card bg-slate-900 border border-red-500/30 rounded-2xl p-6 mb-5">
                <h2 class="setting-title text-white text-lg font-bold mb-2">🚪 Akun</h2>
                <p class="setting-desc text-gray-400 text-sm mb-4">Keluar dari akun TaskVibe.</p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('Yakin ingin keluar dari TaskVibe?')"
                        class="bg-red-600 hover:bg-red-500 text-white font-bold px-5 py-3 rounded-xl transition">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- LIGHT MODE STYLE -->
    <style>
        #settingsPage.settings-light {
            background-color: #f1f5f9;
        }

        #settingsPage.settings-light .setting-card {
            background-color: #ffffff;
            border-color: #cbd5e1;
        }

        #settingsPage.settings-light .setting-title {
            color: #0f172a;
        }

        #settingsPage.settings-light .setting-desc {
            color: #64748b;
        }

        #settingsPage.settings-light .setting-input {
            background-color: #f1f5f9;
            color: #0f172a;
            border-color: #cbd5e1;
        }
    </style>

    <!-- THEME SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const page = document.getElementById('settingsPage');
            const themeSelect = document.getElementById('theme');

            function applyTheme(theme) {
    if (theme === 'light') {
        page.classList.add('settings-light');
        document.documentElement.classList.add('light-mode');
    } else {
        page.classList.remove('settings-light');
        document.documentElement.classList.remove('light-mode');
    }

    themeSelect.value = theme;
    localStorage.setItem('taskvibe_theme', theme);
}

            const savedTheme = localStorage.getItem('taskvibe_theme') || 'dark';

            applyTheme(savedTheme);

            themeSelect.addEventListener('change', function () {
                applyTheme(this.value);
            });
        });
    </script>
</x-app-layout>
