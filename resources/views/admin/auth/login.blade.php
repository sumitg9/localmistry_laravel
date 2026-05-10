<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login — LocalMistry</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={theme:{extend:{colors:{navy:{DEFAULT:'#0a1f5c'},gold:{DEFAULT:'#f5a623'}}}}}</script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>body{font-family:'Inter',sans-serif}:focus-visible{outline:2px solid #f5a623;outline-offset:2px;}</style>
</head>
<body class="h-full bg-gradient-to-br from-[#0a1f5c] via-[#1a3a8f] to-[#0a1f5c] flex items-center justify-center p-4">

  <div class="w-full max-w-sm">
    <!-- Logo -->
    <div class="text-center mb-8">
      <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gold font-extrabold text-white text-2xl shadow-xl">L</span>
      <h1 class="mt-3 text-2xl font-extrabold text-white">LocalMistry</h1>
      <p class="text-sm text-white/50 mt-1">Admin Panel</p>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl shadow-2xl p-8">
      <h2 class="text-lg font-bold text-slate-800 mb-1">Sign in</h2>
      <p class="text-xs text-slate-500 mb-6">Enter your admin credentials to continue.</p>

      @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-3 py-2.5 text-sm text-red-600">{{ session('error') }}</div>
      @endif

      <form method="POST" action="{{ route('admin.login') }}" novalidate>
        @csrf

        <div class="mb-4">
          <label for="email" class="block text-xs font-semibold text-slate-600 mb-1.5">Email Address</label>
          <input type="email" id="email" name="email" value="{{ old('email', 'admin@localmistry.com') }}" required autofocus
                 class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-gold/60 @error('email') border-red-400 bg-red-50 @else border-slate-200 @enderror"
                 placeholder="admin@localmistry.com"/>
          @error('email')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div class="mb-6">
          <label for="password" class="block text-xs font-semibold text-slate-600 mb-1.5">Password</label>
          <input type="password" id="password" name="password" required
                 class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-gold/60"
                 placeholder="••••••••" value="Admin@1234"/>
          @error('password')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex items-center justify-between mb-6">
          <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-gold focus:ring-gold/40"/>
            Remember me
          </label>
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-[#0a1f5c] py-2.5 text-sm font-bold text-white shadow-md hover:bg-[#061244] transition active:scale-95">
          Sign In →
        </button>
      </form>
    </div>

    <p class="mt-4 text-center text-xs text-white/30">© {{ date('Y') }} LocalMistry. All rights reserved.</p>
  </div>

</body>
</html>
