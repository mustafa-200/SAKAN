{{-- أزرار المراجعة اللاحقة: اتراجع وتمام، أو إخفاء، أو ترجيع مخفي --}}
@if ($mode === 'restore')
    <form method="POST" action="{{ route('dashboard.moderation.update', [$type, $id]) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="action" value="restore">
        <button class="btn btn-primary btn-sm" type="submit">رجّعه للموقع</button>
    </form>
@else
    <form method="POST" action="{{ route('dashboard.moderation.update', [$type, $id]) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="action" value="approve">
        <button class="btn btn-primary btn-sm" type="submit">اتراجع وتمام</button>
    </form>
    <form method="POST" action="{{ route('dashboard.moderation.update', [$type, $id]) }}"
          onsubmit="return confirm('المحتوى هيختفي من الموقع من غير ما يتمسح، وتقدر ترجّعه. تمام؟')">
        @csrf @method('PATCH')
        <input type="hidden" name="action" value="hide">
        <button class="btn btn-danger btn-sm" type="submit">اخفيه</button>
    </form>
@endif
