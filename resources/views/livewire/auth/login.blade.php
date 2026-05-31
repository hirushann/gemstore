<div>
    <form wire:submit="login" class="space-y-6">
        <div>
            <flux:heading size="lg" class="text-center mb-6">Sign in to your account</flux:heading>
        </div>

        <flux:input wire:model="email" label="Email address" type="email" required autofocus autocomplete="email" />

        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <flux:label>Password</flux:label>
                <div class="text-sm">
                    <a href="#" class="font-medium text-gem-600 hover:text-gem-500 dark:text-gem-400 dark:hover:text-gem-300">
                        Forgot password?
                    </a>
                </div>
            </div>
            <flux:input wire:model="password" type="password" required autocomplete="current-password" />
        </div>

        <flux:checkbox wire:model="remember" label="Remember me" />

        <div class="pt-2">
            <flux:button type="submit" variant="primary" class="w-full">
                Sign in
            </flux:button>
        </div>
    </form>
</div>
