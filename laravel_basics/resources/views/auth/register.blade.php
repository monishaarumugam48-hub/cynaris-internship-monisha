        <!-- Phone -->
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone number')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone"
                          :value="old('phone')" required autocomplete="tel"
                          inputmode="numeric" maxlength="10" placeholder="9876543210" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>