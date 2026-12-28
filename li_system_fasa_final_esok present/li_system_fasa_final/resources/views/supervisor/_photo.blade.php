@php $photo = $student->resume?->photoDataUri(); @endphp
<span class="sv-photo" aria-hidden="true">@if($photo)<img src="{{ $photo }}" alt="">@else{{ mb_strtoupper(mb_substr($student->user->name, 0, 1)) }}@endif</span>
