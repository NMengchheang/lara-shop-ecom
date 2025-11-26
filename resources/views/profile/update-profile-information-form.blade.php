<div class="custom-profile-update **bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6 w-full max-w-3xl mx-auto**">
    <x-form-section submit="updateProfileInformation">

        <x-slot name="title">
            <div class="**text-xl font-extrabold text-gray-800 border-b pb-2 mb-4**">
                {{ __('Update Profile') }}
            </div>
        </x-slot>

        <x-slot name="description">
            <div class="**text-sm text-gray-500 mb-6**">
                {{ __('Manage your basic account details and profile photo.') }}
            </div>
        </x-slot>

        <x-slot name="form">
            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4 **pt-2**">
                    <input type="file" id="photo" class="hidden"
                                wire:model.live="photo"
                                x-ref="photo"
                                x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                                " />

                    <div class="mt-2" x-show="! photoPreview" style="height: 100px; width: 100px; border-radius: 50%; overflow: hidden; display: inline-block;">
                        <img src="{{ asset('logo/logo-onlineshop.png') }}" alt="Online Shop Logo"  class="rounded-full **size-16** object-cover **border-2 border-white shadow**">
                    </div>

                    <div class="mt-2" x-show="photoPreview" style="display: none;">
                        <span class="block rounded-full **size-16** bg-cover bg-no-repeat bg-center **border-2 border-white shadow**"
                            x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                        </span>
                    </div>

                </div>
            @endif

            <div class="col-span-6 sm:col-span-4 **mt-4**">
                <x-label for="name" value="{{ __('Name') }}" class="**text-gray-700 font-semibold**" />
                {{-- Inputs are clean, white, with a focus ring, not hard border --}}
                <x-input id="name" type="text" class="mt-1 block w-full **bg-gray-50 border-gray-300 rounded-md focus:border-gray-500 focus:ring-1 focus:ring-gray-500**" wire:model="state.name" required autocomplete="name" />
                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4 **mt-4**">
                <x-label for="email" value="{{ __('Email Address') }}" class="**text-gray-700 font-semibold**" />
                <x-input id="email" type="email" class="mt-1 block w-full **bg-gray-50 border-gray-300 rounded-md focus:border-gray-500 focus:ring-1 focus:ring-gray-500**" wire:model="state.email" required autocomplete="username" />
                <x-input-error for="email" class="mt-2" />

                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                    <p class="text-sm mt-2">
                        {{ __('Your email address is unverified.') }}

                        {{-- Links use the main Facebook blue --}}
                        <button type="button" class="underline text-sm **text-[#1877f2]** hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" wire:click.prevent="sendEmailVerification">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if ($this->verificationLinkSent)
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                @endif
            </div>
        </x-slot>

        <x-slot name="actions">
            <x-action-message class="me-3" on="saved">
                {{ __('Saved.') }}
            </x-action-message>

            {{-- Primary Save Button: Classic Facebook blue --}}
            <x-button wire:loading.attr="disabled" wire:target="photo" class="**!bg-[#1877f2] !text-white !border-none !py-2 !px-4 !rounded-lg !font-semibold !text-base transition duration-200 hover:!bg-[#156cd4]**">
                {{ __('Save Changes') }}
            </x-button>
        </x-slot>
    </x-form-section>
</div>
