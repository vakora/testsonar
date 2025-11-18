<div class="contact-form">
    @if ($success)
        <div class="p-4 mb-4 text-white bg-green-500 rounded-lg alert alert-success">
            <strong>Success!</strong> Your message has been sent successfully. We'll get back to you soon.
        </div>
    @endif
    <div class="contact-us">
        <div class="form-contact-us-page">
            <div class="mb-40 mt-30">
                <h3>فرم درخواست ارتباط با ما</h3>
            </div>
            <form wire:submit.prevent="submit" id="form-contact-us-page">
                <div class="input-contact-us-wrap">
                    <fieldset class="input-contact-us">
                        <input type="text" id="full_name" wire:model="full_name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="نام و نام خانوادگی">
                        @error('full_name')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </fieldset>
                    <fieldset class="input-contact-us">
                        <input type="tel" id="mobile" wire:model="mobile"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="شماره تماس">
                        @error('mobile')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </fieldset>
                    <fieldset class="input-contact-us">
                        <input type="email" id="email" wire:model="email"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="آدرس ایمیل">
                        @error('email')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </fieldset>
                    <fieldset class="input-contact-us">
                        <input type="text" id="subject" wire:model="subject"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="عنوان درخواست">
                        @error('subject')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </fieldset>


                </div>
                <textarea id="message" wire:model="message" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded-md"
                    placeholder="متن پیام خود را وارد کنید"></textarea>
                @error('message')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
                <button type="submit">ارسال پیام</button>
            </form>

        </div>

    </div>


</div>
