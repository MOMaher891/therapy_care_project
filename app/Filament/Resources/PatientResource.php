<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PatientResource\Pages;
use App\Filament\Resources\PatientResource\RelationManagers\AppointmentsRelationManager;
use App\Models\Patient;
use App\Models\User;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user-group';

    protected static string | \UnitEnum | null $navigationGroup = 'إدارة المرضى';

    protected static ?string $modelLabel = 'مريض';

    protected static ?string $pluralModelLabel = 'المرضى (Patients)';

    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_PATIENTS_VIEW) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_PATIENTS_MANAGE) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasPermission(User::PERM_PATIENTS_MANAGE) ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isDoctor();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('البيانات الشخصية والطبية')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('اسم المريض (Full Name)')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('phone')
                            ->label('رقم الهاتف (Phone Number)')
                            ->tel()
                            ->required()
                            ->maxLength(50),

                        Forms\Components\TextInput::make('email')
                            ->label('البريد الإلكتروني (Email)')
                            ->email()
                            ->maxLength(255),

                        Forms\Components\DatePicker::make('date_of_birth')
                            ->label('تاريخ الميلاد (Date of Birth)')
                            ->native(false)
                            ->maxDate(today()),

                        Forms\Components\Select::make('gender')
                            ->label('النوع (Gender)')
                            ->options([
                                'male' => 'ذكر (Male)',
                                'female' => 'أنثى (Female)',
                            ])
                            ->native(false),

                        Forms\Components\Textarea::make('notes')
                            ->label('التاريخ المرضي / ملاحظات (Medical Notes)')
                            ->rows(4)
                            ->visible(fn () => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
                            ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('رقم الهاتف')
                    ->searchable()
                    ->icon('heroicon-m-phone'),

                Tables\Columns\TextColumn::make('email')
                    ->label('البريد الإلكتروني')
                    ->searchable()
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('gender')
                    ->label('النوع')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'male' => 'ذكر',
                        'female' => 'أنثى',
                        default => '—',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'male' => 'info',
                        'female' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('appointments_count')
                    ->counts('appointments')
                    ->label('عدد الحجوزات')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('gender')
                    ->label('النوع')
                    ->options([
                        'male' => 'ذكر',
                        'female' => 'أنثى',
                    ]),
            ])
            ->actions([
                \Filament\Actions\Action::make('prepare_session')
                    ->label('تحضير وملاحظات الجلسة')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->color('primary')
                    ->modalHeading(fn (Patient $record) => 'تحضير وملاحظات الجلسة للمريض: ' . $record->name)
                    ->modalDescription('سجل ملاحظات التحضير للجلسة وملاحظات التشخيص السريرية الخاصة بهذا المريض.')
                    ->modalWidth('3xl')
                    ->fillForm(function (Patient $record): array {
                        $latestAppointment = $record->appointments()->latest('date')->latest('start_time')->first();
                        return [
                            'appointment_id' => $latestAppointment?->id,
                            'preparation_notes' => $latestAppointment?->preparation_notes,
                            'notes' => $latestAppointment?->notes,
                            'patient_notes' => $record->notes,
                        ];
                    })
                    ->form([
                        Forms\Components\Textarea::make('patient_notes')
                            ->label('التاريخ المرضي العام للمريض (Medical History)')
                            ->rows(2)
                            ->helperText('الملاحظات الطبية الثابتة في ملف المريض العام.'),

                        Forms\Components\Select::make('appointment_id')
                            ->label('اختر الجلسة المراد تحضيرها / تعديل ملاحظاتها')
                            ->options(fn (Patient $record) => $record->appointments()->orderBy('date', 'desc')->get()->mapWithKeys(fn ($apt) => [
                                $apt->id => "🗓️ جلسة {$apt->date->format('Y-m-d')} ({$apt->start_time} - حالة: {$apt->status})",
                            ]))
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $apt = \App\Models\Appointment::find($state);
                                    if ($apt) {
                                        $set('preparation_notes', $apt->preparation_notes);
                                        $set('notes', $apt->notes);
                                    }
                                }
                            })
                            ->visible(fn (Patient $record) => $record->appointments()->exists()),

                        Forms\Components\Textarea::make('preparation_notes')
                            ->label('ملاحظات التحضير للجلسة (Pre-Session Notes) 📋')
                            ->placeholder('اكتب هنا خطة الجلسة، المحاور المراد مناقشتها، الأسئلة، الواجب المنزلي السابق...')
                            ->rows(3)
                            ->helperText('يتم كتابتها ومراجعتها قبل بدء الجلسة للتحضير للحالة.'),

                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات الجلسة والتشخيص والتوصيات (Clinical Notes) 🩺')
                            ->placeholder('اكتب هنا ملاحظات أثناء أو بعد انتهاء الجلسة، التوصيات، والمهام...')
                            ->rows(4),
                    ])
                    ->action(function (Patient $record, array $data) {
                        if (array_key_exists('patient_notes', $data)) {
                            $record->update(['notes' => $data['patient_notes']]);
                        }

                        if (!empty($data['appointment_id'])) {
                            $apt = \App\Models\Appointment::find($data['appointment_id']);
                            if ($apt) {
                                $apt->update([
                                    'preparation_notes' => $data['preparation_notes'] ?? null,
                                    'notes' => $data['notes'] ?? null,
                                ]);
                            }
                        }

                        Notification::make()
                            ->title('تم حفظ وتحديث ملاحظات وتحضير الجلسة بنجاح')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (Patient $record) => $record->appointments()->exists()),

                \Filament\Actions\ViewAction::make(),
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
        return [
            AppointmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPatients::route('/'),
            'create' => Pages\CreatePatient::route('/create'),
            'view' => Pages\ViewPatient::route('/{record}'),
            'edit' => Pages\EditPatient::route('/{record}/edit'),
        ];
    }
}
