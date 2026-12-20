@props(['user' => null, 'size' => 36])

{{-- صورة المستخدم لو رفع واحدة، وغير كده أول حرف من اسمه.
     بتتستخدم في الهيدر والملف والتقييمات والطلبات وشريك السكن. --}}
@if ($user?->avatarUrl())
    <img class="sk-user-avatar" src="{{ $user->avatarUrl() }}" alt=""
         width="{{ $size }}" height="{{ $size }}" loading="lazy"
         style="width:{{ $size }}px;height:{{ $size }}px">
@else
    <span class="sk-user-avatar sk-user-avatar--initial" aria-hidden="true"
          style="width:{{ $size }}px;height:{{ $size }}px;font-size:{{ max(12, (int) round($size * 0.42)) }}px">{{ $user?->avatarInitial() ?? '؟' }}</span>
@endif
