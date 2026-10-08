<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DoctorAvailabilityResource\Pages;
use App\Models\DoctorAvailability;
use App\Models\User;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DoctorAvailabilityResource extends Resource
{
    protected static ?string $model = DoctorAvailability::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-clock';

    protected static string | \UnitEnum | null $navigationGroup = 'إدارة المواعيد والجدول';

    protected static ?string $modelLabel = 'فترة عمل أسبوعية';

    protected static ?string $pluralModelLabel = 'مواعيد العمل الأسبوعية (Doctor Availability)';

    protected static ?int $navigationSort = 1;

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
                Section::make('تفاصيل موعد العمل')
                    ->description('حدد اليوم وساعات العمل وفترات الجلسات')
                    ->schema([
                        Forms\Components\Select::make('day_of_week')
                            ->label('اليوم من الأسبوع (Day of Week)')
                            ->options(DoctorAvailability::getDayNames())
                            ->required()
                            ->native(false),

                        Forms\Components\TimePicker::make('start_time')
                            ->label('وقت بدء الفترة (Start Time)')
                            ->required()
                            ->seconds(false),

                        Forms\Components\TimePicker::make('end_time')
                            ->label('وقت نهاية الفترة (End Time)')
                            ->required()
                            ->seconds(false)
                            ->rules([
                                fn ($get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                                    $startTime = $get('start_time');
                                    if (! $startTime || ! $value) {
                                        return;
                                    }
                                    if ($startTime === $value) {
                                        $fail('وقت النهاية لا يمكن أن يكون نفس وقت البدء.');
                                        return;
                                    }
                                    $start = \Carbon\Carbon::parse($startTime);
                                    $end = \Carbon\Carbon::parse($value);
                                    if ($end->lessThan($start)) {
                                        $durationHours = $start->diffInMinutes($end->copy()->addDay()) / 60;
                                        if ($durationHours > 16) {
                                            $fail('وقت الانتهاء يجب أن يكون بعد وقت البدء.');
                                        }
                                    }
                                },
                            ]),

                        Forms\Components\TextInput::make('session_duration_minutes')
                            ->label('مدة الجلسة (بالدقائق)')
                            ->numeric()
                            ->default(45)
                            ->minValue(10)
                            ->required()
                            ->suffix('دقيقة'),

                        Forms\Components\TextInput::make('break_duration_minutes')
                            ->label('مدة الاستراحة بعد الجلسة')
                            ->numeric()
                            ->default(15)
                            ->minValue(0)
                            ->required()
                            ->suffix('دقيقة'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('تفعيل الفترة (Active)')
                            ->default(true)
                            ->inline(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('day_name')
                    ->label('اليوم')
                    ->badge()
                    ->color('primary')
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy('day_of_week', $direction)),

                Tables\Columns\TextColumn::make('start_time')
                    ->label('وقت البدء')
                    ->time('h:i A')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_time')
                    ->label('وقت الانتهاء')
                    ->time('h:i A')
                    ->sortable(),

                Tables\Columns\TextColumn::make('session_duration_minutes')
                    ->label('مدة الجلسة')
                    ->suffix(' دقيقة')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('break_duration_minutes')
                    ->label('الاستراحة')
                    ->suffix(' دقيقة')
                    ->alignCenter(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('الحالة (مفعل)')
                    ->alignCenter(),
            ])
            ->defaultSort('day_of_week', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('day_of_week')
                    ->label('تصفية حسب اليوم')
                    ->options(DoctorAvailability::getDayNames()),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('الحالة')
                    ->placeholder('الكل')
                    ->trueLabel('مفعل فقط')
                    ->falseLabel('معطل فقط'),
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
            'index' => Pages\ListDoctorAvailabilities::route('/'),
            'create' => Pages\CreateDoctorAvailability::route('/create'),
            'edit' => Pages\EditDoctorAvailability::route('/{record}/edit'),
        ];
    }
}
