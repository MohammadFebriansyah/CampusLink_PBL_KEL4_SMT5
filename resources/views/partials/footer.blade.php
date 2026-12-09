<footer class="{{ request()->routeIs('home') ? '' : 'mt-16' }} border-t border-fog bg-linen">
    <div class="mx-auto grid max-w-page gap-8 px-4 py-12 sm:px-6 md:grid-cols-4">
        <div class="md:col-span-2">
            <p class="text-subheading font-bold tracking-[-0.4px]">Campus<span class="text-accent">Link</span></p>
            <p class="mt-2 max-w-sm text-graphite">
                Informasi magang, lomba, dan beasiswa untuk mahasiswa Politeknik Negeri Malang dalam satu tempat.
            </p>
        </div>
        <div>
            <p class="font-medium">Informasi</p>
            <ul class="mt-3 space-y-2 text-graphite">
                <li><a href="{{ route('magang.index') }}" class="hover:text-primary hover:underline">Magang</a></li>
                <li><a href="{{ route('lomba.index') }}" class="hover:text-primary hover:underline">Lomba</a></li>
                <li><a href="{{ route('beasiswa.index') }}" class="hover:text-primary hover:underline">Beasiswa</a></li>
            </ul>
        </div>
        <div>
            <p class="font-medium">Pengguna</p>
            <ul class="mt-3 space-y-2 text-graphite">
                @if ($bolehDirektori)
                    <li><a href="{{ route('direktori.index') }}" class="hover:text-primary hover:underline">Direktori</a></li>
                @endif
                @guest
                    <li><a href="{{ route('login') }}" class="hover:text-primary hover:underline">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-primary hover:underline">Daftar</a></li>
                @else
                    @php $penggunaFooter = $saya ?? auth()->user(); @endphp
                    <li>
                        <a href="{{ route($penggunaFooter->role === 'admin' ? 'admin.dashboard' : ($penggunaFooter->role === 'mitra' ? 'mitra.dashboard' : 'dasbor')) }}"
                           class="hover:text-primary hover:underline">Dasbor</a>
                    </li>
                    @if ($penggunaFooter->role === 'mitra')
                        <li><a href="{{ route('mitra.profil.show') }}" class="hover:text-primary hover:underline">Profil</a></li>
                    @elseif ($penggunaFooter->role !== 'admin')
                        <li><a href="{{ route('profil.show') }}" class="hover:text-primary hover:underline">Profil</a></li>
                    @endif
                @endguest
            </ul>
        </div>
    </div>
    <div class="border-t border-fog">
        <p class="mx-auto max-w-page px-4 py-4 text-caption text-ash sm:px-6">
            &copy; 2026 Tim CampusLink, Politeknik Negeri Malang. Pendaftaran kegiatan dapat dilakukan di CampusLink maupun di situs penyelenggara.
        </p>
    </div>
</footer>
