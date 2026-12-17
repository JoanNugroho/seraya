@props(['teks','benang'=>true])
<h1><span class="patch">{{ mb_substr($teks, 0, 1) }}</span>{{ mb_substr($teks, 1) }}@if ($benang)<x-benang />@endif</h1>
