<x-app-layout title="Profile">
    <div class="max-w-4xl mx-auto px-4 py-16 w-full flex-grow space-y-6">
        @foreach (['update-profile-information-form', 'update-password-form', 'delete-user-form'] as $form)
            <div class="bg-[#171b1f] border border-white/5 rounded-lg p-6 sm:p-8">
                <div class="max-w-xl">
                    @include("profile.partials.{$form}")
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
