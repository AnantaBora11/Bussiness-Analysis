<section id="contact" class="py-24 bg-surface relative overflow-hidden">
    <!-- Decorative Blurs -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute top-10 right-10 w-64 h-64 bg-accent/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-80 h-80 bg-secondary/20 rounded-full blur-3xl"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-5xl mx-auto bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-primary/5">
            <div class="flex flex-col md:flex-row">
                <!-- Contact Info Side -->
                <div class="w-full md:w-5/12 bg-primary text-surface p-12 flex flex-col justify-between">
                    <div>
                        <h2 class="text-3xl font-serif font-bold mb-6">{{ $contact['title'] ?? 'Hubungi Kami' }}</h2>
                        <p class="text-accent/80 mb-12 font-light leading-relaxed">
                            {{ $contact['subtitle'] ?? 'Punya pertanyaan atau siap menganalisis produk Anda? Kami di sini untuk membantu.' }}
                        </p>

                        <div class="space-y-8">
                            <div class="flex items-start space-x-4 group">
                                <div class="w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                    <svg class="w-5 h-5 text-accent group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-accent mb-1">Email</h4>
                                    <p class="text-surface/70 text-sm">{{ $contact['email'] ?? 'contact@expertsystem.com' }}</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 group">
                                <div class="w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                    <svg class="w-5 h-5 text-accent group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-accent mb-1">Telepon</h4>
                                    <p class="text-surface/70 text-sm">{{ $contact['phone'] ?? '+62 812 3456 7890' }}</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 group">
                                <div class="w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                    <svg class="w-5 h-5 text-accent group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-accent mb-1">Lokasi</h4>
                                    <p class="text-surface/70 text-sm">{{ $contact['location'] ?? 'Jakarta, Indonesia' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 pt-8 border-t border-accent/20">
                        <p class="text-accent/60 text-xs text-center">&copy; 2024 Expert System. Hak Cipta Dilindungi Undang-Undang.</p>
                    </div>
                </div>

                <!-- Form Side -->
                <div class="w-full md:w-7/12 p-12 bg-white">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @guest
                    <form id="contactForm" action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="first_name" class="text-sm font-bold text-primary tracking-wide">Nama Depan</label>
                                <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" class="w-full px-4 py-3 bg-surface rounded-xl border-none focus:ring-2 focus:ring-secondary/50 transition-all font-light placeholder-primary/40" placeholder="John" required>
                            </div>
                            <div class="space-y-2">
                                <label for="last_name" class="text-sm font-bold text-primary tracking-wide">Nama Belakang</label>
                                <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" class="w-full px-4 py-3 bg-surface rounded-xl border-none focus:ring-2 focus:ring-secondary/50 transition-all font-light placeholder-primary/40" placeholder="Doe" required>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="email" class="text-sm font-bold text-primary tracking-wide">Alamat Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-3 bg-surface rounded-xl border-none focus:ring-2 focus:ring-secondary/50 transition-all font-light placeholder-primary/40" placeholder="john@example.com" required>
                        </div>

                        <div class="space-y-2">
                            <label for="message" class="text-sm font-bold text-primary tracking-wide">Pesan</label>
                            <textarea id="message" name="message" rows="4" class="w-full px-4 py-3 bg-surface rounded-xl border-none focus:ring-2 focus:ring-secondary/50 transition-all font-light placeholder-primary/40 resize-none" placeholder="Ceritakan tentang proyek Anda..." required>{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-4 text-white bg-secondary hover:bg-primary rounded-xl font-bold tracking-wide shadow-lg shadow-secondary/30 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]">
                            Kirim Pesan
                        </button>
                    </form>
                    @endguest

                    @auth
                    <div class="flex flex-col items-center justify-center h-full min-h-[400px] text-center space-y-4 bg-surface rounded-2xl p-8">
                        <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-2">
                            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-primary">Mode Administrator</h3>
                        <p class="text-primary/60 max-w-sm mx-auto">
                            Anda sedang login sebagai Admin. Fitur kirim pesan dinonaktifkan untuk akun administrator.
                        </p>
                        <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 bg-primary text-white rounded-full font-bold text-sm hover:bg-primary/90 transition-colors">
                            Kembali ke Dashboard
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Toast Notification (Top Right Slide) -->
    <div id="toast-notification" class="fixed top-6 right-6 max-w-sm w-full bg-primary border border-white/10 text-white shadow-xl rounded-xl transform translate-x-[120%] transition-transform duration-500 ease-out z-[100]">
        <div class="p-4 flex items-center gap-4">
            <div class="bg-white/20 rounded-full p-2 flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-sm">Pesan Terkirim!</h4>
                <p class="text-xs text-white/80 leading-relaxed" id="toast-message">Kami akan segera menghubungi Anda.</p>
            </div>

            <button onclick="hideToast()" class="p-1 hover:bg-white/10 rounded-full transition-colors text-white/80 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <script>
        document.getElementById('contactForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Mengirim...
            `;

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showToast(data.message);
                    form.reset();
                } else {
                    alert(data.message || 'Terjadi kesalahan. Silakan coba lagi.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan koneksi.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        });

        function showToast(message) {
            const toast = document.getElementById('toast-notification');
            const messageEl = document.getElementById('toast-message');

            if (message) messageEl.textContent = message;

            toast.classList.remove('translate-x-[120%]');

            setTimeout(hideToast, 5000);
        }

        function hideToast() {
            const toast = document.getElementById('toast-notification');
            toast.classList.add('translate-x-[120%]');
        }
    </script>
</section>
