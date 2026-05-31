<div>
    <x-slot:breadcrumbs>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Profile</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </x-slot:breadcrumbs>

    <x-slot:header>
        <div>
            <flux:heading size="xl">Profile Settings</flux:heading>
            <flux:subheading>Manage your account details and password.</flux:subheading>
        </div>
    </x-slot:header>

    <div class="max-w-2xl space-y-8">
        {{-- Profile Information Form --}}
        <flux:card>
            <flux:heading size="sm" class="mb-4">Profile Information</flux:heading>
            <form wire:submit="updateProfile" class="space-y-4">
                <flux:input wire:model="name" label="Name" placeholder="Your Name" required />
                <flux:input wire:model="email" type="email" label="Email Address" placeholder="you@example.com" required />

                <div class="pt-2 flex items-center gap-4">
                    <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="updateProfile">
                        <span wire:loading.remove wire:target="updateProfile">Save Profile</span>
                        <span wire:loading wire:target="updateProfile">Saving...</span>
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Update Password Form --}}
        <flux:card>
            <flux:heading size="sm" class="mb-4">Update Password</flux:heading>
            <flux:subheading size="sm" class="mb-4">Ensure your account is using a long, random password to stay secure.</flux:subheading>
            
            <form wire:submit="updatePassword" class="space-y-4">
                <flux:input wire:model="current_password" type="password" label="Current Password" required />
                <flux:input wire:model="password" type="password" label="New Password" required />
                <flux:input wire:model="password_confirmation" type="password" label="Confirm Password" required />

                <div class="pt-2 flex items-center gap-4">
                    <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="updatePassword">
                        <span wire:loading.remove wire:target="updatePassword">Update Password</span>
                        <span wire:loading wire:target="updatePassword">Updating...</span>
                    </flux:button>
                </div>
            </form>
        </flux:card>
    </div>
</div>
