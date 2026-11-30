@props(['fallback'])

<div class="page-history-controls" aria-label="Navigasi riwayat halaman">
    <button type="button" data-history-back data-history-fallback="{{ $fallback }}" aria-label="Kembali ke halaman sebelumnya" title="Kembali ke halaman sebelumnya">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path d="M19 12H5m0 0 7 7m-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <button type="button" data-history-forward aria-label="Lanjut ke halaman berikutnya" title="Lanjut ke halaman berikutnya jika tersedia">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path d="M5 12h14m0 0-7-7m7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
</div>
