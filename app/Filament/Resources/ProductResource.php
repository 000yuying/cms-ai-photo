<?php

namespace App\Filament\Resources;

use App\Actions\GenerateProductContentAction;
use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Services\ImageCompressionService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('商品圖片')
                    ->schema([
                        FileUpload::make('image_path')
                            ->image()
                            ->directory('products')
                            ->saveUploadedFileUsing(function (UploadedFile $file, ImageCompressionService $service) {
                                return $service->compress($file, 'products');
                            })
                            ->columnSpanFull()
                            ->hintAction(
                                Action::make('generateAIContent')
                                    ->label('AI 自動生成文案')
                                    ->icon('heroicon-m-sparkles')
                                    ->action(function (Set $set, $state, $generateAction) {
                                        if (! ($generateAction instanceof GenerateProductContentAction)) {
                                            $generateAction = app(GenerateProductContentAction::class);
                                        }

                                        if (! $state) {
                                            Notification::make()
                                                ->title('請先上傳圖片')
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        if (empty(config('services.gemini.key'))) {
                                            Notification::make()
                                                ->title('AI 配置錯誤')
                                                ->body('請在 .env 中設定 GEMINI_API_KEY')
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        try {
                                            $compressionService = app(ImageCompressionService::class);
                                            
                                            $content = retry(2, function () use ($state, $compressionService, $generateAction) {
                                                if ($state instanceof TemporaryUploadedFile) {
                                                    $imageData = $compressionService->compressToData($state);
                                                    return $generateAction->executeWithData($imageData, 'image/jpeg');
                                                } elseif (is_string($state)) {
                                                    $fullPath = Storage::disk('public')->path($state);
                                                    if (file_exists($fullPath)) {
                                                        $imageData = $compressionService->compressToData($fullPath);
                                                        return $generateAction->executeWithData($imageData, 'image/jpeg');
                                                    } else {
                                                        throw new \Exception('找不到圖片檔案，請嘗試重新上傳。');
                                                    }
                                                }
                                                throw new \Exception('不支援的圖片狀態格式。');
                                            }, 500); // 500ms sleep between retries

                                            $set('title.zh_TW', $content->titles['zh_TW']);
                                            $set('seo_description.zh_TW', $content->descriptions['zh_TW']);
                                            $set('title.en', $content->titles['en']);
                                            $set('seo_description.en', $content->descriptions['en']);

                                            Notification::make()
                                                ->title('文案已自動生成')
                                                ->success()
                                                ->send();
                                        } catch (\Exception $e) {
                                            Notification::make()
                                                ->title('生成失敗')
                                                ->body($e->getMessage())
                                                ->danger()
                                                ->send();
                                        }
                                    })
                            ),
                    ]),

                Tabs::make('Languages')
                    ->tabs([
                        Tabs\Tab::make('繁體中文')
                            ->schema([
                                TextInput::make('title.zh_TW')
                                    ->label('商品標題')
                                    ->required(),
                                Textarea::make('seo_description.zh_TW')
                                    ->label('SEO 描述')
                                    ->rows(3),
                            ]),
                        Tabs\Tab::make('English')
                            ->schema([
                                TextInput::make('title.en')
                                    ->label('Product Title')
                                    ->required(),
                                Textarea::make('seo_description.en')
                                    ->label('SEO Description')
                                    ->rows(3),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('圖片'),
                Tables\Columns\TextColumn::make('title.zh_TW')
                    ->label('標題 (中文)')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title.en')
                    ->label('Title (EN)')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
