@pushonce('styles', 'katalog-tanpa-foto')
    <style>
        .label-tanpa-foto {
            display:grid;
            place-items:center;
            position:absolute;
            inset:0;
            container-type:inline-size;
            pointer-events:none;
            background-color:#fcf3e5;
            background-image:repeating-linear-gradient(0deg,#c9905714 0 11px,transparent 11px 22px),
                             repeating-linear-gradient(90deg,#c9905714 0 11px,transparent 11px 22px);
        }
        .label-tanpa-foto > span {
            background:#fffaf1;
            color:#73412a;
            padding:15px 25px 11px;
            border-radius:6px;
            outline:1px dashed #b78562;
            outline-offset:-5px;
            box-shadow:1px 3px 5px #905f3326;
            transform:rotate(-4deg);
            font:650 18px/1.4 Fraunces,Georgia,serif !important;
            text-align:center;
        }
        .label-tanpa-foto svg {display:block;margin:2px auto 0}
        @container (max-width:180px) {
            .label-tanpa-foto > span {padding:6px;font-size:12px !important;outline-offset:-3px}
            .label-tanpa-foto svg {display:none}
        }
    </style>
@endpushonce
<span class="label-tanpa-foto">
    <span>
        Tanpa foto
        <svg width="76" height="18" viewBox="0 0 76 18" fill="none" aria-hidden="true">
            <path d="M1 11C14 1 36 19 40 8S23 6 32 12S55 6 68 7" stroke="#b6422c" stroke-width="1.6" stroke-linecap="round"/>
            <path d="M53 8L75 2 55 11Q50 12 53 8" fill="#24555a"/>
        </svg>
    </span>
</span>
