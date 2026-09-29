<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MyProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user';

    protected static ?string $navigationLabel = 'حسابي الشخصي';

    protected static ?string $title = 'الملف الشخصي والحساب (My Profile)';

    protected static string | \UnitEnum | null $navigationGroup = 'إعدادات الحساب والعيادة';

    protected static ?int $navigationSort = 98;

    public static function canAccess(): bool
    {
        return !(auth()->user()?->isDoctor() ?? false);
    }

    public static function shouldRegisterNavigation(): bool
    {
        return !(auth()->user()?->isDoctor() ?? false);
    }

    protected string $view = 'filament.pages.my-profile';

    public ?array $personalData = [];
    public ?array $passwordData = [];

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->personalData = [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'avatar_url' => $user->avatar_url,
        ];

        $this->form->fill($this->personalData);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Grid::make(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('الاسم الكامل')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->required()
                            ->unique(User::class, 'email', fn () => Auth::user())
                            ->maxLength(255),

                        TextInput::make('phone')
                            ->label('رقم الهاتف')
                            ->tel()
                            ->maxLength(50),

                        FileUpload::make('avatar_url')
                            ->label('الصورة الشخصية')
                            ->image()
                            ->avatar()
                            ->disk('public')
                            ->directory('avatars')
                            ->maxSize(2048),
                    ]),
            ])
            ->statePath('personalData');
    }

    public function updatePersonalInfo(): void
    {
        $data = $this->form->getState();

        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'avatar_url' => $data['avatar_url'] ?? $user->avatar_url,
        ]);

        Notification::make()
            ->title('تم تحديث البيانات الشخصية بنجاح')
            ->success()
            ->send();
    }

    public function updatePassword(): void
    {
        $this->validate([
            'passwordData.current_password' => ['required', 'current_password'],
            'passwordData.password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'passwordData.current_password.required' => 'يرجى إدخال كلمة المرور الحالية.',
            'passwordData.current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
            'passwordData.password.required' => 'يرجى إدخال كلمة المرور الجديدة.',
            'passwordData.password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'password' => Hash::make($this->passwordData['password']),
        ]);

        $this->passwordData = [];

        Notification::make()
            ->title('تم تغيير كلمة المرور بنجاح 🔒')
            ->success()
            ->send();
    }

    public function getUserRoleLabel(): string
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isDoctor()) {
            return 'طبيب / مدير عام (Doctor & Administrator)';
        }

        return 'مساعد العيادة / سكرتارية (Clinic Assistant)';
    }
}
