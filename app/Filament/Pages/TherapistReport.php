<?php

namespace App\Filament\Pages;

use App\Filament\Pages\BasePage;
use App\Models\Branch;
use App\Models\DailyRoomRecord;
use App\Models\InvoiceRoom;
use App\Models\Therapist;
use App\Service\CustomPaginator;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Livewire\WithPagination;
use UnitEnum;

class TherapistReport extends BasePage
{

    use WithPagination;
    // Permissions
    protected static function getPermissionName(): string
    {
        return 'therapist-report';
    }

    protected static string | UnitEnum | null  $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Therapist Report';

    // protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
      protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-chart-bar';

    protected string $view = 'filament.pages.therapist-report';
    



    public function getBreadcrumbs(): array
    {
        return [
            // route('filament.admin.pages.room-management') => 'Reports',
            // route('filament.admin.pages.check-bill') => 'Therapist Logs'
        ];
    }

    //  ==========================================


    public $branchId;
    public $branchName;
    public $years;
    public $months;
    public $selectedMonth;
    public $selectedYear;
    public $searchKeyword = '';




    public function mount(){
        $this->branchId = session('branch_id');
        $this->branchName = Branch::find(session('branch_id'))->name;
        $this->selectedMonth = now()->month;
        $this->selectedYear = now()->year;
        $earlist_year = Carbon::parse(DailyRoomRecord::min('created_at'))->year;
        $this->years = range($earlist_year, now()->year);
        
        $this->months = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August', 
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];
    }

    public function getTherapistList(){

        $service_records = DailyRoomRecord::with('therapistType', 'therapist')
                            ->whereMonth('created_at', $this->selectedMonth)    
                            ->whereYear('created_at', $this->selectedYear)
                            ->select('id', 'therapist_id', 'service_type', 'start_time', 'end_time')
                            ->whereNotNull('invoice_id')
                            ->get();
        
        $searchKeyword = $this->searchKeyword;
        
        $filterIds = null;
        if($searchKeyword)
        {
            $filterIds = Therapist::where('name', 'like', "%$searchKeyword%")
                ->orWhere('therapist_code','like', "%$searchKeyword%")->pluck('id');
        }

        $result = $service_records->groupBy('therapist_id')
                   ->when($filterIds !== null, function ($collection) use ($filterIds) {
                        return $collection->filter(fn ($records, $id) => $filterIds->contains($id));
                    })
                    ->map(function ($records) {
                      
                        $therapist = $records->first()->therapist;
                        return [
                            'therapist_id' => $therapist->id,
                            'name' => $therapist->name,
                            'phone' => $therapist->phone,
                            'therapist_code' => $therapist->therapist_code,
                            'price' => $therapist->price,
                            'total_time_by_monthly' => $records->sum('total_time'),
                        ];
                    })
                    ->sortByDesc('total_time')
                    ->values();
            return CustomPaginator::paginate($result, 5);
    }


    public function applyFilter(){
        $this->getTherapistList();
    }


    public function therapistDetail($therapist_id)
    {
        return redirect()->route('filament.admin.pages.therapist-detail-report', ['therapist_id' => $therapist_id]);
    }

}