<?php

namespace App\Livewire;

use Adereksisusanto\DapodikAPI\Dapodik;
use App\Services\Dapodik\DapodikGuruImportService;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Throwable;

class ModalAmbilDapodikGuru extends Component
{
    public bool $loading = false;

    public int $imported = 0;

    public string $message = '';

    public int $total = 0;

    public int $current = 0;

    public function tarik(DapodikGuruImportService $importer): void
    {
        abort_unless(auth()->user()?->usertype === 'admin', 403);

        $this->loading = true;
        $this->imported = 0;
        $this->current = 0;
        $this->message = __('admin.dapodik_fetching');

        try {
            $dapodik = new Dapodik(
                (string) config('services.dapodik.host'),
                (string) config('services.dapodik.port'),
            );

            $api = $dapodik->api(
                (string) config('services.dapodik.token'),
                (string) config('services.dapodik.npsn'),
            );

            $items = $api->gtk();
            $this->total = $items->count();

            $this->imported = $importer->import($items);
            $this->current = $this->imported;
            $this->message = __('admin.dapodik_imported_message', ['count' => $this->imported]);
        } catch (Throwable $exception) {
            $this->message = $exception->getMessage();
        } finally {
            $this->loading = false;
        }
    }

    public function render(): View
    {
        return view('livewire.modal-ambil-dapodik-guru');
    }
}
