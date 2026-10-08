<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DoctorTimeOffResource\Pages;
use App\Models\DoctorTimeOff;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class DoctorTimeOffResource extends Resource
{
    protected static ?string $model = DoctorTimeOff::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string | \UnitEnum | null $navigationGroup = 'إدارة المواعيد والجدول';

    protected static ?string $modelLabel = 'إجازة / استثناء';

    protected static ?string $pluralModelLabel = 'الإجازات والاستثناءات (Doctor Time Off)';

    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_DOCTOR_SCHEDULE_MANAGE) ?? false;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_DOCTOR_SCHEDULE_MANAGE) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_DOCTOR_SCHEDULE_MANAGE) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasPermission(User::PERM_DOCTOR_SCHEDULE_MANAGE) ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasPermission(User::PERM_DOCTOR_SCHEDULE_MANAGE) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('تفاصيل الإجازة / الاستثناء')
                    ->description('سجّل الأيام أو الساعات التي يتعذر فيها استقبال حجوزات')
                    ->schema([
                        Forms\Components\DatePicker::make('date')
                            ->label('تاريخ الإجازة (Date)')
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('reason')
                            ->label('سبب الإجازة (Reason)')
                            ->placeholder('مثل: إجازة سنوية، مؤتمر طبي، ظرف طارئ')
                            ->maxLength(255),

                        Forms\Components\TimePicker::make('start_time')
                            ->label('وقت البدء (Start Time)')
                            ->seconds(false)
                            ->helperText('اتركه فارغاً إذا كانت إجازة طوال اليوم'),

                        Forms\Components\TimePicker::make('end_time')
                            ->label('وقت الانتهاء (End Time)')
                            ->seconds(false)
                            ->rules([
                                fn ($get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                                    $startTime = $get('start_time');
                                    if (! $startTime || ! $value) {
                                        return;
                                    }
                                    if ($startTime === $value) {
                                        $fail('وقت الانتهاء لا يمكن أن يكون نفس وقت البدء.');
                                        return;
                                    }
                                    $start = Carbon::parse($startTime);
                                    $end = Carbon::parse($value);
                                    if ($end->lessThan($start)) {
                                        $durationHours = $start->diffInMinutes($end->copy()->addDay()) / 60;
                                        if ($durationHours > 16) {
                                            $fail('وقت الانتهاء يجب أن يكون بعد وقت البدء.');
                                        }
                                    }
                                },
                            ])
                            ->helperText('اتركه فارغاً إذا كانت إجازة طوال اليوم'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('التاريخ')
                    ->date('l، d F Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('نوع الإجازة')
                    ->badge()
                    ->state(fn (DoctorTimeOff $record): string => $record->isFullDay() ? 'يوم كامل (Full Day)' : 'فترة جزئية (Partial)')
                    ->color(fn (DoctorTimeOff $record): string => $record->isFullDay() ? 'danger' : 'warning'),

                Tables\Columns\TextColumn::make('period')
                    ->label('الفترة الزمنية')
                    ->state(function (DoctorTimeOff $record): string {
                        if ($record->isFullDay()) {
                            return 'اليوم بالكامل';
                        }
                        return Carbon::parse($record->start_time)->format('h:i A') . ' - ' . Carbon::parse($record->end_time)->format('h:i A');
                    }),

                Tables\Columns\TextColumn::make('reason')
                    ->label('السبب / ملاحظات')
                    ->searchable()
                    ->default('—'),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                Tables\Filters\Filter::make('upcoming')
                    ->label('الإجازات القادمة فقط')
                    ->query(fn ($query) => $query->whereDate('date', '>=', today())),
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
            'index' => Pages\ListDoctorTimeOffs::route('/'),
            'create' => Pages\CreateDoctorTimeOff::route('/create'),
            'edit' => Pages\EditDoctorTimeOff::route('/{record}/edit'),
        ];
    }
}
