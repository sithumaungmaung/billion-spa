<?php

namespace App\Filament\Pages;

use App\Filament\Pages\BasePage;
use App\Jobs\InvoiceExportExcelJob;
use App\Models\Invoice;
use App\Services\ExportService;
use BackedEnum;
use Filament\Pages\Page;
use Livewire\WithPagination;

class InvoiceList extends BasePage
{

    // Permissions
    protected static function getPermissionName(): string
    {
        return 'invoice-view';
    }

    protected static bool $shouldRegisterNavigation = true;


    protected string $view = 'filament.pages.invoice-list';
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document-text'; // Replace 'heroicon-o-document-text' with your desired icon

    use WithPagination;

    public static function getNavigationLabel(): string
    {
        return 'Invoice';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Billing';
    }

    public $branchId;
    public $invoices;
    public $invoice_no;
    public $searchKeyword;
    public $startDate;
    public $endDate;


    public $excelStartDate;
    public $excelEndDate ;

    public function mount(){
        $this->branchId = session('branch_id');
        $this->excelEndDate = now()->toDateString();
    }
    public function getInvoices()
    {
        $query = Invoice::where('branch_id', $this->branchId);

        $query = $query->when($this->searchKeyword, function ($query){

            $query->where(function ($q) {
                $keywords = "%$this->searchKeyword%";

                $q->where('invoice_no', 'like', $keywords)
                    ->orWhere('invoice_datetime', 'like', $keywords)
                    ->orWhere('sub_total', 'like', $keywords)
                    ->orWhere('grand_total', 'like', $keywords);
            });
        });

        $query = $query->when($this->startDate && $this->endDate, function ($q) {
                 $q->whereBetween('invoice_datetime', [$this->startDate, $this->endDate  ." 23:59:59"]);
        });


        return $query->orderBy('id', 'desc')->paginate(10);

    }

    // public function exportInvoice()
    // {
    //     dispatch(new InvoiceExportExcelJob($this->excelStartDate, $this->excelEndDate));
    //     return redirect()->route('filament.admin.pages.invoice-list');
    // }

    public function showInvoiceDetail($invoice_no)
    {
        return redirect()->route('filament.admin.pages.invoice-detail', ['invoice_no' => $invoice_no]);
    }



}