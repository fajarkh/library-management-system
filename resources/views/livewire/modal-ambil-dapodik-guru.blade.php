<div
    wire:ignore.self
    class="modal fade"
    id="dapodikGuruModal"
    tabindex="-1"
    aria-labelledby="dapodikGuruModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dapodikGuruModalLabel">{{ __('admin.dapodik_modal_title') }}</h5>
            </div>

            <div class="modal-body">
                <p class="text-muted">{{ $message }}</p>

                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $total ? round(($current / $total) * 100) : 0 }}%" wire:loading.attr="disabled"></div>
                </div>

                <div class="d-flex justify-content-between small mt-2">
                    <span>{{ __('admin.dapodik_progress') }}: <span>{{ $total ? round(($current / $total) * 100) : 0 }}%</span></span>
                    <span><span>{{ $current }}</span> / <span>{{ $total }}</span></span>
                </div>

                <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mt-4">
                    <button
                        type="button"
                        class="btn btn-success"
                        wire:click="tarik"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove>{{ __('admin.dapodik_start') }}</span>
                        <span wire:loading>{{ __('admin.dapodik_processing') }}</span>
                    </button>

                    <span class="small">
                        <span wire:loading>{{ __('admin.dapodik_fetching') }}</span>
                        <span wire:loading.remove>{{ __('admin.dapodik_hint') }}</span>
                    </span>
                </div>

                <div class="mt-3 small">
                    <div>{{ __('admin.dapodik_imported') }}: <span>{{ $imported }}</span></div>
                    <div>{{ __('admin.dapodik_total') }}: <span>{{ $total }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Listen for the open event from the trigger button
        window.addEventListener('open-dapodik-guru-modal', function() {
            const modal = document.getElementById('dapodikGuruModal');
            if (modal && window.bootstrap) {
                const bsModal = new bootstrap.Modal(modal);
                bsModal.show();
            }
        });

        // Listen for close event from Livewire
        window.addEventListener('close-dapodik-guru-modal', function() {
            const modal = document.getElementById('dapodikGuruModal');
            if (modal && window.bootstrap) {
                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) {
                    bsModal.hide();
                }
            }
        });
    });
</script>
@endpush
