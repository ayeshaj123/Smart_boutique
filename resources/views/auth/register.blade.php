<x-guest-layout>
    <div class="flex items-center justify-center p-4 relative z-10 min-h-screen pt-20 pb-10">
        <div class="glass rounded-2xl p-8 md:p-10 w-full max-w-md shadow-2xl relative">
            <div class="text-center mb-8">
                <div class="inline-block p-3 rounded-2xl bg-gradient-to-br from-lav/10 to-gold/10 mb-3">
                    <i class="fas fa-crown text-3xl text-gold"></i>
                </div>
                <h1 class="font-cor font-bold text-3xl text-lav-deep">Create Account</h1>
                <p class="text-sm text-char/60 mt-1 font-kar">Join Smart Boutique AI</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Full Name</label>
                    <input type="text" name="name" required placeholder="Enter your name" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" value="{{ old('name') }}">
                    <p class="text-xs text-red-500 mt-1">{{ $errors->first('name') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" value="{{ old('email') }}">
                    <p class="text-xs text-red-500 mt-1">{{ $errors->first('email') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Select Your Role</label>
                    <select name="role" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" required>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User (Customer)</option>
                        <option value="vendor" {{ old('role') == 'vendor' ? 'selected' : '' }}>Vendor (Shop Owner)</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    <p class="text-xs text-red-500 mt-1">{{ $errors->first('role') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Password</label>
                    <input type="password" name="password" required placeholder="Create a password" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm">
                    <p class="text-xs text-red-500 mt-1">{{ $errors->first('password') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Confirm Password</label>
                    <input type="password" name="password_confirmation" required placeholder="Confirm password" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm">
                </div>

                <button type="submit" class="btn-h w-full text-center block">Register</button>
            </form>
            <p class="text-center text-sm text-char/60 mt-6 font-kar">
                Already have an account? 
                <a href="{{ route('login') }}" class="text-lav-deep font-semibold hover:underline">Sign In</a>
            </p>
        </div>
    </div>
</x-guest-layout>