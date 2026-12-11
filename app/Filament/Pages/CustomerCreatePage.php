<?php

namespace App\Filament\Pages;

use App\Models\Branch;
use App\Models\CustomerInfo;
use App\Models\User;
use UnitEnum;
use BackedEnum;
use Carbon\Carbon;

use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;



class CustomerCreatePage extends BasePage
{

    // Permissions
    protected static function getPermissionName(): string
    {
        return 'customer-view';
    }

    protected string $view = 'filament.pages.customer-create-page';

    protected static string | UnitEnum | null $navigationGroup = 'Admin, Therapists & Customers ';

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-users';

    // protected static ?string $recordTitleAttribute = 'Admin';

    protected static ?string $navigationLabel = 'Customers';

    protected static ?int $navigationSort = 3;

    // ------------------------------------------------------

    public $name = '';
    public $phone = '';
    public $selectedBranch = '';
    public $date_of_birth = '';
    public $currentAmount = 0;

    public $branches = [];

    public ?int $editingCustomerId = null;

    protected $uniqueCustomerID = '';


    public function mount(): void
    {
        $this->getBranches();
        $this->selectedBranch = session('branch_id');
    }

    public function createCustomer(): void
    {
        abort_unless(auth()->user()?->can('customer-create'), 403);

        $this->validateCustomer();
        $this->autoGenerateEmailAndPassword();


        DB::transaction(function () {
            $customerCreation = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => $this->password,
                'email_verified_at' => Carbon::now()
            ]);

            $customerCreation->assignRole('customer');

            if($customerCreation)
            {
                CustomerInfo::create([
                    'customer_id' => $this->uniqueCustomerID,
                    'user_id' => $customerCreation->id,
                    'branch_id' => $this->selectedBranch,
                    'phone' => $this->phone,
                    'date_of_birth' => $this->date_of_birth ? Carbon::parse($this->date_of_birth) : null,
                ]);
            }
        });

        $this->resetCustomerForm();

    }

    public function editCustomer(int $customerId): void
    {
        abort_unless(auth()->user()?->can('customer-update'), 403);

        $customer = $this->findBranchCustomer($customerId);

        $this->editingCustomerId = $customer->id;
        $this->name = $customer->name;
        $this->phone = $customer->customerInfo->phone ?? '';
        $this->selectedBranch = (string) $customer->customerInfo->branch_id;
        $this->date_of_birth = $customer->customerInfo->date_of_birth?->format('Y-m-d') ?? '';
        $this->currentAmount = $customer->customerInfo->current_amount;
        $this->resetValidation();
    }

    public function updateCustomer(): void
    {
        abort_unless(auth()->user()?->can('customer-update'), 403);

        $this->validateCustomer();
        $customer = $this->findBranchCustomer($this->editingCustomerId);

        DB::transaction(function () use ($customer) {
            $customer->update([
                'name' => $this->name,
            ]);

            $customer->customerInfo->update([
                'branch_id' => $this->selectedBranch,
                'phone' => $this->phone,
                'date_of_birth' => $this->date_of_birth ? Carbon::parse($this->date_of_birth) : null,
                'current_amount' => $this->currentAmount,
            ]);
        });

        $this->resetCustomerForm();
    }

    public function cancelEdit(): void
    {
        $this->resetCustomerForm();
    }

    public function deleteCustomer(int $customerId): void
    {
        abort_unless(auth()->user()?->can('customer-delete'), 403);

        $customer = $this->findBranchCustomer($customerId);

        if ((int) $customer->customerInfo->current_amount !== 0) {
            Notification::make()
                ->danger()
                ->title('Customer cannot be deleted')
                ->body('The current amount must be 0 before deleting this customer.')
                ->send();

            return;
        }

        DB::transaction(function () use ($customer) {
            $customer->delete();
        });

        if ($this->editingCustomerId === $customerId) {
            $this->resetCustomerForm();
        }

        Notification::make()
            ->success()
            ->title('Customer deleted')
            ->send();
    }


    public function getBranches(): void
    {
        $this->branches = Branch::all();
    }


    public function getCustomerList()
    {
        return User::role('customer')->with('customerInfo')
        ->whereHas('customerInfo', function ($query) {
            $query->where('branch_id', session('branch_id'));
        })
        ->paginate(20);
    }

    protected function validateCustomer(): array
    {
        return $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'selectedBranch' => ['required', Rule::exists('branches', 'id')],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'currentAmount' => ['required', 'integer', 'min:0'],
        ]);
    }

    protected function findBranchCustomer(?int $customerId): User
    {
        return User::role('customer')
            ->with('customerInfo')
            ->whereKey($customerId)
            ->whereHas('customerInfo', function ($query) {
                $query->where('branch_id', session('branch_id'));
            })
            ->firstOrFail();
    }

    protected function resetCustomerForm(): void
    {
        $this->reset(['name', 'phone', 'date_of_birth', 'editingCustomerId', 'currentAmount']);
        $this->selectedBranch = session('branch_id');
        $this->resetValidation();
    }

    // ======================================        ========================================

    private function autoGenerateEmailAndPassword(): void
    {
        $randNum = rand(1000, 9999);
        $email  = "CUSTOMER_".str_replace(' ', '_', $this->name)."_".substr(time(), 0, 5)."_".$randNum."@gmail.com";
        $password = Hash::make($email);
        $uniqueCustomerID = 'CUS-'
            . substr(md5(uniqid('', true)), 0, 6) // random 6 chars
            . substr((string) time(), 0, 5);      // first 5 digits of timestamp
        $this->email = $email;
        $this->password = $password;
        $this->uniqueCustomerID = $uniqueCustomerID;
    }







}
