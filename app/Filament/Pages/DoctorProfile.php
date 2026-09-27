<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DoctorProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationLabel = 'الملف الشخصي للطبيب';

    protected static ?string $title = 'الملف الشخصي وإعدادات الطبيب';

    protected static string | \UnitEnum | null $navigationGroup = 'إعدادات الحساب والعيادة';

    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.doctor-profile';

    public ?array $data = [];

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->form->fill([
            'name' => $user->name,
            'title' => $user->title,
            'specialty' => $user->specialty,
            'bio' => $user->bio,
            'email' => $user->email,
            'phone' => $user->phone,
            'whatsapp' => $user->whatsapp,
            'clinic_address' => $user->clinic_address,
            'session_price' => $user->session_price ?? 500,
            'avatar_url' => $user->avatar_url,
            'signature_url' => $user->signature_url,
            'social_facebook' => $user->social_facebook,
            'social_instagram' => $user->social_instagram,
            'social_linkedin' => $user->social_linkedin,
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Tabs::make('DoctorProfileTabs')
                    ->tabs([
                        Tab::make('البيانات المهنية والشخصية')
                            ->icon('heroicon-o-user')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('الاسم الكامل للطبيب')
                                        ->placeholder('د. محمد أحمد')
                                        ->required()
                                        ->maxLength(255)
                                        ->prefixIcon('heroicon-o-user'),

                                    TextInput::make('title')
                                        ->label('اللقب والدرجة العلمية')
                                        ->placeholder('استشاري الطب النفسي وعلاج الإدمان')
                                        ->maxLength(255)
                                        ->prefixIcon('heroicon-o-academic-cap'),

                                    TextInput::make('specialty')
                                        ->label('التخصص الدقيق')
                                        ->placeholder('العلاج النفسي، القلق، الاكتئاب، والاستشارات الأسرية')
                                        ->columnSpanFull()
                                        ->prefixIcon('heroicon-o-sparkles'),

                                    Textarea::make('bio')
                                        ->label('النبذة التعريفية (Bio)')
                                        ->placeholder('اكتب نبذة مختصرة تظهر للمرضى في صفحة الحجز والتعريف بالطبيب...')
                                        ->rows(4)
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('الصور والتوقيع الرقمي')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Grid::make(2)->schema([
                                    Section::make('الصورة الشخصية (Avatar)')
                                        ->description('تظهر في القائمة العلوية وبوابة الحجز')
                                        ->schema([
                                            FileUpload::make('avatar_url')
                                                ->label('صورة الطبيب')
                                                ->avatar()
                                                ->disk('public')
                                                ->directory('doctor/avatars')
                                                ->image()
                                                ->imageEditor()
                                                ->circleCropper()
                                                ->maxSize(2048)
                                                ->alignCenter(),
                                        ])->columnSpan(1),

                                    Section::make('التوقيع الإلكتروني (Signature)')
                                        ->description('يستخدم في اعتماد الروشتات والتقارير الطبية')
                                        ->schema([
                                            FileUpload::make('signature_url')
                                                ->label('صورة التوقيع (PNG مفرغ)')
                                                ->disk('public')
                                                ->directory('doctor/signatures')
                                                ->image()
                                                ->imageEditor()
                                                ->maxSize(2048)
                                                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'])
                                                ->helperText('يفضل رفع صورة بخلفية شفافة (PNG) لضمان أفضل وضوح عند الطباعة.'),
                                        ])->columnSpan(1),
                                ]),
                            ]),

                        Tab::make('العيادة ومعلومات التواصل')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('phone')
                                        ->label('رقم هاتف العيادة / الحجز')
                                        ->tel()
                                        ->placeholder('01000000000')
                                        ->prefixIcon('heroicon-o-phone'),

                                    TextInput::make('whatsapp')
                                        ->label('رقم الواتساب')
                                        ->tel()
                                        ->placeholder('01000000000')
                                        ->prefixIcon('heroicon-o-chat-bubble-left-ellipsis'),

                                    TextInput::make('session_price')
                                        ->label('سعر الكشف / الجلسة الافتراضي')
                                        ->numeric()
                                        ->suffix('ج.م')
                                        ->prefixIcon('heroicon-o-banknotes'),

                                    TextInput::make('clinic_address')
                                        ->label('عنوان العيادة والمقر')
                                        ->placeholder('مثال: شارع التحرير، الدقي، الجيزة')
                                        ->prefixIcon('heroicon-o-map-pin'),
                                ]),

                                Section::make('روابط التواصل الاجتماعي')
                                    ->description('تظهر للمرضى في منصات التواصل الخاصة بالعيادة')
                                    ->collapsed(false)
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextInput::make('social_facebook')
                                                ->label('رابط فيسبوك (Facebook)')
                                                ->url()
                                                ->placeholder('https://facebook.com/...'),

                                            TextInput::make('social_instagram')
                                                ->label('رابط انستغرام (Instagram)')
                                                ->url()
                                                ->placeholder('https://instagram.com/...'),

                                            TextInput::make('social_linkedin')
                                                ->label('رابط لينكدإن (LinkedIn)')
                                                ->url()
                                                ->placeholder('https://linkedin.com/in/...'),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('الأمان وكلمة المرور')
                            ->icon('heroicon-o-lock-closed')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('email')
                                        ->label('البريد الإلكتروني لتسجيل الدخول')
                                        ->email()
                                        ->required()
                                        ->maxLength(255)
                                        ->prefixIcon('heroicon-o-envelope')
                                        ->columnSpanFull(),

                                    TextInput::make('current_password')
                                        ->label('كلمة المرور الحالية')
                                        ->password()
                                        ->revealable()
                                        ->helperText('مطلوبة فقط في حال أردت تغيير كلمة المرور.')
                                        ->prefixIcon('heroicon-o-key'),

                                    TextInput::make('new_password')
                                        ->label('كلمة المرور الجديدة')
                                        ->password()
                                        ->revealable()
                                        ->helperText('اترك هذا الحقل فارغاً إذا لم ترغب في التغيير.')
                                        ->prefixIcon('heroicon-o-lock-closed'),

                                    TextInput::make('new_password_confirmation')
                                        ->label('تأكيد كلمة المرور الجديدة')
                                        ->password()
                                        ->revealable()
                                        ->same('new_password')
                                        ->prefixIcon('heroicon-o-check-circle')
                                        ->columnSpanFull(),
                                ]),
                            ]),
                    ])
                    ->activeTab(1)
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        /** @var User $user */
        $user = Auth::user();

        // Check if password change was requested
        if (!empty($state['new_password'])) {
            if (empty($state['current_password'])) {
                Notification::make()
                    ->title('خطأ في التحقق')
                    ->body('يرجى إدخال كلمة المرور الحالية لتتمكن من تعيين كلمة مرور جديدة.')
                    ->danger()
                    ->send();
                return;
            }

            if (!Hash::check($state['current_password'], $user->password)) {
                Notification::make()
                    ->title('كلمة المرور الحالية غير صحيحة')
                    ->body('يرجى التأكد من كتابة كلمة المرور الحالية بشكل صحيح.')
                    ->danger()
                    ->send();
                return;
            }

            $user->password = Hash::make($state['new_password']);
        }

        // Update fields
        $user->name = $state['name'];
        $user->title = $state['title'] ?? null;
        $user->specialty = $state['specialty'] ?? null;
        $user->bio = $state['bio'] ?? null;
        $user->email = $state['email'];
        $user->phone = $state['phone'] ?? null;
        $user->whatsapp = $state['whatsapp'] ?? null;
        $user->clinic_address = $state['clinic_address'] ?? null;
        $user->session_price = $state['session_price'] ?? 500;
        $user->avatar_url = $state['avatar_url'] ?? null;
        $user->signature_url = $state['signature_url'] ?? null;
        $user->social_facebook = $state['social_facebook'] ?? null;
        $user->social_instagram = $state['social_instagram'] ?? null;
        $user->social_linkedin = $state['social_linkedin'] ?? null;

        $user->save();

        // Clear password fields
        $this->data['current_password'] = null;
        $this->data['new_password'] = null;
        $this->data['new_password_confirmation'] = null;

        Notification::make()
            ->title('تم حفظ البيانات بنجاح')
            ->body('تم تحديث ملف الطبيب وإعدادات العيادة بنجاح.')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('حفظ التعديلات')
                ->icon('heroicon-m-check-badge')
                ->color('primary')
                ->submit('save'),
        ];
    }
}
