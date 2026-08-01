<x-guest-layout>
    <div class="flex items-center justify-center p-4 relative z-10 min-h-screen pt-20 pb-10">
        <div class="glass rounded-2xl p-8 md:p-10 w-full max-w-md shadow-2xl relative">
            <div class="text-center mb-8">
                <div class="inline-block p-3 rounded-2xl bg-gradient-to-br from-lav/10 to-gold/10 mb-3">
                    <i class="fas fa-crown text-3xl text-gold"></i>
                </div>
                <h1 class="font-cor font-bold text-3xl text-lav-deep">Welcome Back</h1>
                <p class="text-sm text-char/60 mt-1 font-kar">Sign in to continue your journey</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Email Address</label>
                    <input type="email" name="email" required autofocus placeholder="Enter your email" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" value="{{ old('email') }}">
                    <p class="text-xs text-red-500 mt-1">{{ $errors->first('email') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Password</label>
                    <input type="password" name="password" required placeholder="Enter your password" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm">
                    <p class="text-xs text-red-500 mt-1">{{ $errors->first('password') }}</p>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center text-sm text-char/70 font-kar">
                        <input type="checkbox" name="remember" class="rounded border-lav-light/40 text-lav-deep focus:ring-lav-deep mr-2">
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-gold font-medium hover:underline">Forgot Password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-h w-full text-center block">Sign In</button>
            </form>
            <p class="text-center text-sm text-char/60 mt-6 font-kar">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-lav-deep font-semibold hover:underline">Create one</a>
            </p>
        </div>
    </div>
</x-guest-layout>