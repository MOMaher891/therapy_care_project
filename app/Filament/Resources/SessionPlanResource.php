<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SessionPlanResource\Pages;
use App\Models\SessionPlan;
use App\Models\User;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SessionPlanResource extends Resource
{
    protected static ?string $model = SessionPlan::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-tag';

    protected static string | \UnitEnum | null $navigationGroup = 'الإدارة المالية والأسعار';

    protected static ?string $modelLabel = 'خطة / سعر جلسة';

    protected static ?string $pluralModelLabel = 'خطط وأسعار الجلسات (Pricing Plans)';

    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_SESSION_PLANS_MANAGE) ?? false;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_SESSION_PLANS_MANAGE) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_SESSION_PLANS_MANAGE) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasPermission(User::PERM_SESSION_PLANS_MANAGE) ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasPermission(User::PERM_SESSION_PLANS_MANAGE) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('معلومات الخطة والتسعير الأساسي')
                    ->description('أدخل تفاصيل نوع الجلسة أو الباقة والأسعار المعتمدة')
                    ->icon('heroicon-o-currency-dollar')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('اسم الخطة / نوع الجلسة')
                            ->placeholder('مثال: جلسة استشارة نفسية أولى، باقة 4 جلسات...')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('price')
                            ->label('سعر الجلسة / الخطة (ج.م)')
                            ->required()
                            ->numeric()
                            ->prefix('EGP')
                            ->placeholder('500'),

                        Forms\Components\TextInput::make('original_price')
                            ->label('السعر قبل الخصم (اختياري)')
                            ->numeric()
                            ->prefix('EGP')
                            ->placeholder('600')
                            ->helperText('يستخدم لإظهار نسبة الخصم والتوفير للمريض تلقائياً'),

                        Forms\Components\TextInput::make('duration_minutes')
                            ->label('مدة الجلسة (بالدقائق)')
                            ->required()
                            ->numeric()
                            ->default(45)
                            ->suffix('دقيقة'),

                        Forms\Components\TextInput::make('sessions_count')
                            ->label('عدد الجلسات المشمولة')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->suffix('جلسة')
                            ->helperText('1 للجلسة الفردية، أو 4 / 8 للباقات العلاجية'),
                    ])
                    ->columns(2),

                Section::make('الوصف والمميزات الإضافية')
                    ->description('توضيح تفاصيل الجلسة وما تقدمه للمريض')
                    ->icon('heroicon-o-sparkles')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->label('وصف الجلسة / الباقة')
                            ->placeholder('اكتب تفاصيل ما تتضمنه هذه الجلسة، الحالات المستهدفة، أو أسلوب العلاج المتبع...')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TagsInput::make('features')
                            ->label('مميزات وخدمات الباقة (Features)')
                            ->placeholder('اكتب الميزة ثم اضغط Enter...')
                            ->helperText('مثال: تقرير تقييم نفسي، روشتة علاجية معتمدة، متابعة أسبوعية')
                            ->columnSpanFull(),
                    ]),

                Section::make('خيارات التفعيل والظهور')
                    ->description('التحكم في إتاحة الحجز وترتيب الخطة')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->schema([
                        Grid::make(3)->schema([
                            Forms\Components\Toggle::make('is_active')
                                ->label('تفعيل الخطة (متاحة للحجز)')
                                ->default(true)
                                ->helperText('عند الإيقاف لن تظهر في قائمة الحجوزات'),

                            Forms\Components\Toggle::make('is_featured')
                                ->label('باقة مميزة / الأكثر طلباً ⭐')
                                ->default(false)
                                ->helperText('إظهار شارة تمييز لهذه الباقة'),

                            Forms\Components\TextInput::make('sort_order')
                                ->label('ترتيب العرض')
                                ->numeric()
                                ->default(0)
                                ->helperText('الرقم الأصغر يظهر في البداية'),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم الخطة / الجلسة')
                    ->weight('bold')
                    ->searchable()
                    ->description(fn (SessionPlan $record): string => $record->description ? \Illuminate\Support\Str::limit($record->description, 50) : ''),

                Tables\Columns\TextColumn::make('price')
                    ->label('السعر الحالي')
                    ->money('EGP')
                    ->sortable()
                    ->weight('bold')
                    ->color('success'),

                Tables\Columns\TextColumn::make('original_price')
                    ->label('السعر الأصلي')
                    ->money('EGP')
                    ->placeholder('—')
                    ->color('gray'),

                Tables\Columns\TextColumn::make('discount')
                    ->label('نسبة التوفير')
                    ->state(fn (SessionPlan $record) => $record->discount_percentage ? "خصم {$record->discount_percentage}%" : '—')
                    ->badge()
                    ->color(fn (SessionPlan $record) => $record->discount_percentage ? 'danger' : 'gray'),

                Tables\Columns\TextColumn::make('duration_minutes')
                    ->label('المدة')
                    ->formatStateUsing(fn ($state) => "{$state} دقيقة")
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('sessions_count')
                    ->label('عدد الجلسات')
                    ->formatStateUsing(fn ($state) => $state == 1 ? 'جلسة فردية' : "باقة {$state} جلسات")
                    ->badge()
                    ->color('primary'),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('مميزة')
                    ->boolean(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('الحالة (مفعلة)'),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('حالة التفعيل')
                    ->boolean(),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('الخطط المميزة')
                    ->boolean(),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSessionPlans::route('/'),
            'create' => Pages\CreateSessionPlan::route('/create'),
            'edit' => Pages\EditSessionPlan::route('/{record}/edit'),
        ];
    }
}
