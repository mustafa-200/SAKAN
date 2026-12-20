<form class="sk-form" id="contactForm" action="{{ route('theme.contact.store') }}" method="POST" data-sk-once>
    @csrf
    @if (session('status'))
        <div class="sk-alert sk-alert--ok" role="status">{{ session('status') }}</div>
    @endif
    <div class="sk-form-row">
        <div class="sk-field">
            <label for="name">الاسم بالكامل</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required minlength="4" @class(['is-invalid' => $errors->has('name')]) @error('name') aria-describedby="err-name" aria-invalid="true" @enderror>
            @error('name')<p class="sk-error" id="err-name">{{ $message }}</p>@enderror
        </div>
        <div class="sk-field">
            <label for="phone">رقم الهاتف</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" dir="ltr" placeholder="01xxxxxxxxx" required @class(['is-invalid' => $errors->has('phone')]) @error('phone') aria-describedby="err-phone" aria-invalid="true" @enderror>
            @error('phone')<p class="sk-error" id="err-phone">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="sk-field">
        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" dir="ltr" required @class(['is-invalid' => $errors->has('email')]) @error('email') aria-describedby="err-email" aria-invalid="true" @enderror>
        @error('email')<p class="sk-error" id="err-email">{{ $message }}</p>@enderror
    </div>
    <div class="sk-field">
        <label for="message">رسالتك <span class="sk-hint">(اختياري)</span></label>
        <textarea id="message" name="message" placeholder="بتدور على سكن فين؟ أو سؤالك عن إيه؟" @class(['is-invalid' => $errors->has('message')]) @error('message') aria-describedby="err-message" aria-invalid="true" @enderror>{{ old('message') }}</textarea>
        @error('message')<p class="sk-error" id="err-message">{{ $message }}</p>@enderror
    </div>
    <button class="sk-btn" type="submit">إرسال الرسالة</button>
</form>
