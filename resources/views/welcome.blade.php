<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Monitoring Hafalan Al-Qur'an</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans">
        <div class="bg-emerald-50 text-gray-800 dark:bg-gray-900 dark:text-gray-100">
            <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-emerald-600 selection:text-white">
                <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                    <!-- Navigation Links -->
                    <div class="absolute top-4 right-4">
                        @if (Route::has('login'))
                            <div class="space-x-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-300">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 dark:bg-emerald-500 dark:hover:bg-emerald-600">Log in</a>
                                @endauth
                            </div>
                        @endif
                    </div>

                    <header class="text-center py-10">
                        <h1 class="text-4xl font-bold text-emerald-700 dark:text-emerald-400 mb-4">
                            Monitoring Hafalan Al-Qur'an
                        </h1>
                        <p class="text-xl text-emerald-600 dark:text-emerald-400 font-semibold">
                            SMP INSAN KARIM QURANIC BOARDING SCHOOL
                        </p>
                    </header>

                    <main class="mt-6">
                        <div class="grid gap-8 lg:grid-cols-2">
                            <!-- Motivational Image 1 -->
                            <div class="relative overflow-hidden rounded-xl shadow-lg group">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ2djC64HjePd9gawwEoHppBgpm-m_yAX0s9A&s" alt="Quran" class="w-full h-64 object-cover transform group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/90 to-transparent p-6 flex flex-col justify-end">
                                    <h3 class="text-white text-xl font-bold mb-2">"Sebaik-baik kalian adalah yang belajar Al-Qur'an dan mengajarkannya"</h3>
                                    <p class="text-emerald-100">- HR. Bukhari -</p>
                                </div>
                            </div>

                            <!-- Motivational Image 2 -->
                            <div class="relative overflow-hidden rounded-xl shadow-lg group">
                                <img src="https://msbsaceh.com/wp-content/uploads/2021/07/IMG_20210720_181223_970-780x470.jpg" alt="Islamic Study" class="w-full h-64 object-cover transform group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/90 to-transparent p-6 flex flex-col justify-end">
                                    <h3 class="text-white text-xl font-bold mb-2">"Bacalah Al-Qur'an, karena ia akan datang pada hari kiamat sebagai pemberi syafa'at bagi pembacanya"</h3>
                                    <p class="text-emerald-100">- HR. Muslim -</p>
                                </div>
                            </div>

                            <!-- Motivational Cards -->
                            <div class="lg:col-span-2 grid gap-6 md:grid-cols-3 mt-8">
                                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 text-center shadow-lg hover:shadow-xl transition duration-300">
                                    <div class="text-emerald-600 text-4xl mb-4">🌟</div>
                                    <h3 class="text-lg font-bold text-emerald-700 dark:text-emerald-400 mb-2">Istiqomah</h3>
                                    <p class="text-gray-600 dark:text-gray-300">Konsisten dalam menghafal walau hanya sedikit, lebih baik daripada banyak tapi tidak berkelanjutan.</p>
                                </div>

                                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 text-center shadow-lg hover:shadow-xl transition duration-300">
                                    <div class="text-emerald-600 text-4xl mb-4">💪</div>
                                    <h3 class="text-lg font-bold text-emerald-700 dark:text-emerald-400 mb-2">Semangat</h3>
                                    <p class="text-gray-600 dark:text-gray-300">Setiap ayat yang kamu hafal adalah langkah menuju kemuliaan di sisi Allah SWT.</p>
                                </div>

                                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 text-center shadow-lg hover:shadow-xl transition duration-300">
                                    <div class="text-emerald-600 text-4xl mb-4">🎯</div>
                                    <h3 class="text-lg font-bold text-emerald-700 dark:text-emerald-400 mb-2">Fokus</h3>
                                    <p class="text-gray-600 dark:text-gray-300">Jadikan Al-Qur'an sebagai prioritas dan teman setia dalam kehidupanmu.</p>
                                </div>
                            </div>
                        </div>
                    </main>

                    <footer class="py-16 text-center text-sm text-emerald-600 dark:text-emerald-400">
                        Sistem Monitoring Hafalan Al-Qur'an - SMP INSAN KARIM QBS &copy; 2025
                    </footer>
                </div>
            </div>
        </div>
    </body>
</html>
