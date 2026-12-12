<div
    x-data="{
        showDapodikModal: false,
        current: @entangle('current'),
        total: @entangle('total'),

        get progress() {
            return this.total ? Math.round((this.current / this.total) * 100) : 0;
        },

        init() {
            window.addEventListener('open-dapodik-guru-modal', () => {
                this.showDapodikModal = true;
                this.current = 0;
                this.total = 0;
            });
        }
    }"
    x-show="showDapodikModal"
    x-cloak
    x-transition.opacity
    @keydown.escape.window="showDapodikModal = false"
    class="d-flex align-items-center justify-content-center"
    style="position: fixed; inset: 0; z-index: 1060; background: rgba(0, 0, 0, 0.5);"
>
    <div class="card mb-0" style="width: 100%; max-width: 640px;" @click.away="showDapodikModal = false">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">{{ __('admin.dapodik_modal_title') }}</h4>
            <button type="button" class="btn btn-sm btn-secondary" @click="showDapodikModal = false">
                {{ __('general.close') }}
            </button>
        </div>

        <div class="card-body">
            <p class="text-white-50">{{ $message }}</p>

            <div class="progress bg-secondary" style="height: 8px;">
                <div class="progress-bar bg-primary" role="progressbar" :style="'width: ' + progress + '%'"></div>
            </div>

            <div class="d-flex justify-content-between small mt-2">
                <span>{{ __('admin.dapodik_progress') }}: <span x-text="progress"></span>%</span>
                <span><span x-text="current"></span> / <span x-text="total"></span></span>
            </div>

            <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mt-4">
                <button
                    type="button"
                    class="btn btn-success"
                    wire:loading.attr="disabled"
                    @click.prevent="$wire.tarik()"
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
                <div>{{ __('admin.dapodik_imported') }}: {{ $imported }}</div>
                <div>{{ __('admin.dapodik_total') }}: {{ $total }}</div>
            </div>
        </div>
    </div>
</div>
