{{-- مساعد سكني: بحث بالكلام بدل الفلاتر. الردود والكروت بتتبني في sakani-assistant.js --}}
<div class="sk-asst" id="skAssistant"
     data-message-url="{{ route('assistant.message') }}"
     data-clear-url="{{ route('assistant.clear') }}">
    <button type="button" class="sk-asst-launch" id="skAssistantLaunch"
            aria-haspopup="dialog" aria-expanded="false" aria-controls="skAssistantPanel">
        <i class="fa-regular fa-comments" aria-hidden="true"></i>
        <span>مساعد سكني</span>
    </button>

    <section class="sk-asst-panel" id="skAssistantPanel" role="dialog" aria-modal="false"
             aria-labelledby="skAssistantTitle" hidden>
        <header class="sk-asst-head">
            <img src="{{ asset('assets/img/sakani-icon.png') }}" alt="" width="38" height="38">
            <div>
                <strong id="skAssistantTitle">مساعد سكني</strong>
                <small>قولي بتدور على إيه، وأنا أدور لك</small>
            </div>
            <button type="button" class="sk-asst-icon" id="skAssistantClear" title="محادثة جديدة" aria-label="محادثة جديدة">
                <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
            </button>
            <button type="button" class="sk-asst-icon" id="skAssistantClose" aria-label="إغلاق المساعد">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </header>

        <div class="sk-asst-messages" id="skAssistantMessages" aria-live="polite"></div>

        <div class="sk-asst-suggestions" id="skAssistantSuggestions"></div>

        <form class="sk-asst-form" id="skAssistantForm">
            @csrf
            <label class="sk-sr" for="skAssistantInput">اكتب طلبك</label>
            <input id="skAssistantInput" type="text" autocomplete="off" maxlength="500"
                   placeholder="مثال: شقة بنات مفروشة في حدود ألفين جنيه">
            <button type="submit" aria-label="إرسال">
                <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
            </button>
        </form>
    </section>
</div>
