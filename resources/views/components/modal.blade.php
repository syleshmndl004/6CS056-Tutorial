@props(['id'])

<div id="{{ $id }}" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
    <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-2xl">
        <div class="modal-header mb-5 flex items-center justify-between gap-4">
            <h2 id="{{ $id }}-title" class="text-lg font-semibold text-slate-900">{{ $title ?? '' }}</h2>
            <button type="button" class="modal-close rounded-md px-2 text-2xl leading-none text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close" data-modal-close>&times;</button>
        </div>
        <div class="modal-body text-sm text-slate-700"></div>
    </div>
</div>
