<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'DM Sans', sans-serif; }
    h1, h2, .brand-name { font-family: 'Syne', sans-serif; }

    .grid-lines {
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
      background-size: 32px 32px;
    }

    .orb-1 {
      position: absolute;
      width: 280px; height: 280px;
      background: rgba(99,88,219,0.35);
      border-radius: 50%;
      filter: blur(60px);
      top: -80px; right: -80px;
      pointer-events: none;
    }

    .orb-2 {
      position: absolute;
      width: 200px; height: 200px;
      background: rgba(29,158,117,0.25);
      border-radius: 50%;
      filter: blur(50px);
      bottom: 40px; left: -50px;
      pointer-events: none;
    }

    .field-input {
      width: 100%;
      background: #f9f9f9;
      border: 1px solid #e5e5e5;
      border-radius: 8px;
      padding: 10px 12px;
      font-size: 14px;
      font-family: 'DM Sans', sans-serif;
      color: #111;
      transition: border-color 0.15s, box-shadow 0.15s;
      outline: none;
      box-sizing: border-box;
    }

    .field-input:focus {
      border-color: #6358DB;
      box-shadow: 0 0 0 3px rgba(99,88,219,0.12);
    }

    .field-input::placeholder { color: #aaa; }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(14px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-up { animation: fadeUp 0.4s ease both; }
    .delay-1 { animation-delay: 0.05s; }
    .delay-2 { animation-delay: 0.1s; }
    .delay-3 { animation-delay: 0.15s; }
    .delay-4 { animation-delay: 0.2s; }
    .delay-5 { animation-delay: 0.25s; }

    @keyframes spin { to { transform: rotate(360deg); } }
    .spin { animation: spin 0.8s linear infinite; }
  </style>
</head>
<body class="h-full bg-gray-100 flex items-center justify-center p-4 min-h-screen">

  <div class="w-full max-w-3xl flex rounded-2xl overflow-hidden shadow-2xl" style="min-height: 540px;">

    {{-- ===== LEFT PANEL ===== --}}
    <div class="hidden lg:flex lg:w-5/12 flex-col justify-between p-8 relative overflow-hidden" style="background: #0f0e17;">
      <div class="grid-lines"></div>
      <div class="orb-1"></div>
      <div class="orb-2"></div>

      {{-- Brand --}}
      <div class="relative z-10">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background: #6358DB;">
          <svg width="22" height="22" viewBox="0 0 20 20" fill="none">
            <path d="M10 2L17 6V14L10 18L3 14V6L10 2Z" fill="white" fill-opacity="0.9"/>
          </svg>
        </div>
        <p class="brand-name text-white text-sm font-bold tracking-widest uppercase">Acme Corp</p>
      </div>

      {{-- Tagline + Testimonial --}}
      <div class="relative z-10">
        <h2 class="text-white text-2xl font-bold leading-snug mb-4">
          Work smarter,<br>
          <span style="color: #6358DB;">not harder.</span>
        </h2>
        <div class="pl-3" style="border-left: 2px solid rgba(99,88,219,0.5);">
          <p class="text-sm leading-relaxed mb-1" style="color: rgba(255,255,255,0.5);">
            "Platform terbaik yang pernah kami gunakan. Produktivitas tim meningkat drastis."
          </p>
          <p class="text-xs" style="color: rgba(255,255,255,0.3);">— Budi Santoso, CTO Tokopedia</p>
        </div>
      </div>
    </div>

    {{-- ===== RIGHT PANEL (FORM) ===== --}}
    <div class="flex-1 bg-white flex flex-col justify-center px-8 py-10">

      {{-- Heading --}}
      <div class="animate-fade-up mb-6">
        <h1 class="text-2xl font-bold text-gray-900" style="font-family:'Syne',sans-serif;">Selamat datang kembali</h1>
        <p class="text-sm text-gray-500 mt-1">Masuk ke akun Anda untuk melanjutkan</p>
      </div>

      {{-- Validation Errors --}}
      @if ($errors->any())
        <div class="animate-fade-up delay-1 flex items-start gap-2 rounded-lg px-4 py-3 mb-4 text-sm"
             style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;">
          <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
          </svg>
          <ul class="list-none space-y-0.5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- Form --}}
      <form action="{{ route('action.login') }}" method="POST" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div class="animate-fade-up delay-2">
          <label for="email" class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-widest">
            Email
          </label>
          <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autocomplete="email"
            placeholder="nama@perusahaan.com"
            class="field-input"
          />
        </div>

        {{-- Password --}}
        <div class="animate-fade-up delay-3">
          <div class="flex items-center justify-between mb-1.5">
            <label for="password" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest">
              Password
            </label>
            <a href="#" class="text-xs font-medium" style="color: #6358DB;">Lupa password?</a>
          </div>
          <input
            id="password"
            type="password"
            name="password"
            required
            autocomplete="current-password"
            placeholder="••••••••"
            class="field-input"
          />
        </div>

        {{-- Submit --}}
        <div class="animate-fade-up delay-4 pt-1">
          <button
            type="submit"
            class="w-full flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold text-white transition-all duration-150 hover:opacity-90 active:scale-95"
            style="background: #6358DB;"
          >
            <span>Masuk</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </button>
        </div>
      </form>

      {{-- Divider --}}
      <div class="animate-fade-up delay-5 flex items-center gap-3 my-5">
        <div class="flex-1 h-px bg-gray-200"></div>
        <span class="text-xs text-gray-400">atau</span>
        <div class="flex-1 h-px bg-gray-200"></div>
      </div>

      {{-- Google Button --}}
      <div class="animate-fade-up delay-5">
        <button
          type="button"
          class="w-full flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors duration-150"
        >
          <svg width="16" height="16" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
          </svg>
          Lanjutkan dengan Google
        </button>
      </div>

      {{-- Sign up link --}}
      <p class="animate-fade-up delay-5 mt-6 text-center text-sm text-gray-500">
        Belum punya akun?
        <a href="#" class="font-semibold" style="color: #6358DB;">Mulai 14 hari gratis</a>
      </p>

    </div>
  </div>

</body>
</html>