<?php

namespace App\Filament\Pages;

use App\Filament\Pages\BasePage;
use App\Models\DailyRoomRecord;
use App\Models\ExtraServiceSale;
use App\Models\InvoiceExtraService;
use App\Models\InvoiceProduct;
use App\Models\ProductSale;
use App\Models\Therapist;
use Carbon\Carbon;

class TherapistDetailReport extends BasePage
{
    // Permissions
    protected static function getPermissionName(): string
    {
        return 'therapist-report-detail';
    }

    protected static ?string $title = 'Therapist Detail Report';
    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.therapist-detail-report';



    public $branchId;
    public $years;
    public $months;

    public ?string $therapist_id = null;
    public ?string $selectedMonth = null;
    public ?string $selectedYear = null;

    public $therapist;
    public $dailyRoomRecords = [];
    public $monthlySessions = 0;
    public $totalTime = 0;
    public $totalEarnings = 0;

    public $extraServices = [];
    public $productSale = [];
    public $totalExtraServicesEarnings = 0;
    public $totalProductSaleEarnings = 0;
    public $products = [];

    protected array $queryString = [
        'therapist_id',
    ];

    public function redirectToReport()
    {
        return redirect()->route('filament.admin.pages.therapist-report');
    }

    

    public function mount(): void
    {
        $this->branchId = session('branch_id');
        $earlist_year = Carbon::parse(DailyRoomRecord::min('created_at'))->year;
        $this->years = range($earlist_year, now()->year);
        $this->months = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August', 
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];

        $this->getData(); 
    }

    public function getBranchName(): ?string
    {
        return $this->therapist?->branch?->name;
    }

    public function getData(){
        
        $this->therapist = Therapist::find($this->therapist_id);

        $this->selectedMonth = $this->selectedMonth ?? now()->month;
        $this->selectedYear = $this->selectedYear ?? now()->year;
        
        // $this->totalSessions = $this->therapist->dailyRoomRecordsTotalCount();
        // $this->totalTime = $this->therapist->daily_room_records_total_time;
         
        
        $this->dailyRoomRecords = DailyRoomRecord::with('room', 'therapistType', 'extraServices')
                                ->where('branch_id', $this->branchId)
                                ->where('therapist_id', $this->therapist_id)
                                ->whereMonth('created_at', $this->selectedMonth)
                                ->whereYear('created_at', $this->selectedYear)
                                ->orderBy('created_at', 'desc')
                                ->whereNotNull('invoice_id')
                                ->get();
        // dd($this->dailyRoomRecords->toArray());
        $this->getExtraServiceSale();
        $this->getProductSale();

        $this->monthlySessions = $this->dailyRoomRecords->count();
        $this->monthlyHours = $this->dailyRoomRecords->sum('total_time');
        
        $this->totalEarnings = $this->dailyRoomRecords->sum(function ($record) {
            return ($record->service_type_price ?? 0)
                + ($record->room_price ?? 0)
                + ($record->therapist?->price ?? 0);
        });
    }
 

    public function applyFilter()
    {

        $this->getData();
    }


    public function getExtraServiceSale()
    {
        $recordIds = $this->dailyRoomRecords->pluck('invoice_id');
        $this->extraServices = InvoiceExtraService::whereIn('invoice_id', $recordIds)
                                ->with('extraService')
                                ->get(); 
    
    
        $this->totalExtraServicesEarnings = $this->extraServices->sum(
            fn($sale) => $sale->total_price,
        ); 
    }


    public function getProductSale()
    {
        $recordIds = $this->dailyRoomRecords->pluck('invoice_id');
        $this->productSale = InvoiceProduct::whereIn('invoice_id', $recordIds)
                            ->with('product')->get(); 
       

        $this->totalProductSaleEarnings = $this->productSale->sum(
            fn($sale) => $sale->total_price,
        ); 
    }

}